<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\LokasiKantor;
use App\Models\Shift;
use App\Models\User;
use App\Services\KinerjaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SelfServiceAbsensiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Karyawan $karyawan;

    protected Shift $shift;

    protected LokasiKantor $lokasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shift = Shift::create([
            'nama_shift' => 'Pagi',
            'jam_masuk' => '07:00:00',
            'jam_keluar' => '15:00:00',
            'toleransi_terlambat_menit' => 15,
            'is_active' => true,
        ]);

        $this->lokasi = LokasiKantor::create([
            'nama_lokasi' => 'Meja TU Nibasa',
            'qr_token' => 'TU-NIBASA-TEST-123',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
            'radius_meter' => 25,
            'is_active' => true,
        ]);

        $this->user = User::create([
            'name' => 'Guru Salma',
            'email' => 'salma@nibasa.id',
            'password' => bcrypt('password123'),
            'role' => 'guru',
        ]);

        $this->karyawan = Karyawan::create([
            'user_id' => $this->user->id,
            'nik' => 'GR999',
            'nama_lengkap' => 'Guru Salma',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);
    }

    public function test_halaman_scanner_bisa_diakses_guru()
    {
        $response = $this->actingAs($this->user)->get('/karyawan/absensi');
        $response->assertStatus(200);
        $response->assertSee('Presensi Scan QR Meja TU');
    }

    public function test_karyawan_dashboard_loads_correctly_when_not_checked_in()
    {
        $response = $this->actingAs($this->user)->get('/karyawan/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Belum Absen Masuk');
        $response->assertSee('Buka Kamera Scanner Meja TU');
    }

    public function test_karyawan_dashboard_loads_correctly_when_checked_in()
    {
        Absensi::create([
            'karyawan_id' => $this->karyawan->id,
            'shift_id' => $this->shift->id,
            'lokasi_kantor_id' => $this->lokasi->id,
            'tanggal' => today(),
            'waktu_masuk' => now(),
            'status' => 'hadir',
        ]);

        $response = $this->actingAs($this->user)->get('/karyawan/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Sudah Absen Masuk');
    }

    public function test_scan_meja_tu_berhasil_di_dalam_radius()
    {
        Carbon::setTestNow('2026-11-24 07:10:00');

        $response = $this->actingAs($this->user)->postJson('/karyawan/absensi/proses', [
            'qr_token' => 'TU-NIBASA-TEST-123',
            'latitude' => -6.20880010, // ~1 meter dari meja TU
            'longitude' => 106.84560010,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'masuk',
                'status_kehadiran' => 'hadir',
            ]);

        $this->assertDatabaseHas('tb_absensi', [
            'karyawan_id' => $this->karyawan->id,
            'status' => 'hadir',
        ]);
    }

    public function test_scan_ditolak_jika_di_luar_radius_meja_tu()
    {
        $response = $this->actingAs($this->user)->postJson('/karyawan/absensi/proses', [
            'qr_token' => 'TU-NIBASA-TEST-123',
            'latitude' => -6.22000000, // ~1.2 km dari kantor
            'longitude' => 106.84560000,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'type' => 'out_of_radius',
            ]);

        $this->assertDatabaseMissing('tb_absensi', [
            'karyawan_id' => $this->karyawan->id,
        ]);
    }

    public function test_scan_ditolak_jika_qr_token_salah()
    {
        $response = $this->actingAs($this->user)->postJson('/karyawan/absensi/proses', [
            'qr_token' => 'QR-PALSU-SEMBARANGAN',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'type' => 'error',
            ]);
    }

    public function test_scan_pulang_setelah_jam_kerja_berhasil()
    {
        // 1. Absen masuk jam 07:00
        Carbon::setTestNow('2026-11-24 07:00:00');
        $this->actingAs($this->user)->postJson('/karyawan/absensi/proses', [
            'qr_token' => 'TU-NIBASA-TEST-123',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
        ]);

        // 2. Absen pulang jam 15:05 (sudah melewati jam pulang shift 15:00)
        Carbon::setTestNow('2026-11-24 15:05:00');
        $response = $this->actingAs($this->user)->postJson('/karyawan/absensi/proses', [
            'qr_token' => 'TU-NIBASA-TEST-123',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'keluar',
            ]);

        $absensi = Absensi::where('karyawan_id', $this->karyawan->id)->first();
        $this->assertNotNull($absensi->waktu_keluar);
        $this->assertEquals(485, $absensi->durasi_kerja_menit);
    }

    public function test_kalkulasi_kinerja_dan_leaderboard()
    {
        // Buat absensi hadir
        Carbon::setTestNow('2026-11-24 07:00:00');
        Absensi::create([
            'karyawan_id' => $this->karyawan->id,
            'shift_id' => $this->shift->id,
            'lokasi_kantor_id' => $this->lokasi->id,
            'tanggal' => '2026-11-24',
            'waktu_masuk' => '2026-11-24 07:00:00',
            'waktu_keluar' => '2026-11-24 15:00:00',
            'status' => 'hadir',
            'durasi_kerja_menit' => 480,
        ]);

        $service = app(KinerjaService::class);
        $leaderboard = $service->getLeaderboard(11, 2026);

        $this->assertNotEmpty($leaderboard['semua']);
        $this->assertDatabaseHas('tb_penilaian_kinerja', [
            'karyawan_id' => $this->karyawan->id,
            'bulan' => 11,
            'tahun' => 2026,
        ]);
    }

    public function test_foto_karyawan_termuat_di_dashboard_jika_tersedia()
    {
        Storage::fake('public');
        Storage::disk('public')->put('karyawan-foto/test.jpg', 'fake-image-content');

        $this->karyawan->update(['foto' => 'karyawan-foto/test.jpg']);

        $response = $this->actingAs($this->user)->get('/karyawan/dashboard');
        $response->assertStatus(200);
        $response->assertSee('karyawan-foto/test.jpg');
    }
}

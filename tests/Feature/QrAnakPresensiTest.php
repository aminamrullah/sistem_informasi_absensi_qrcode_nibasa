<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\Karyawan;
use App\Models\LokasiKantor;
use App\Models\NotifikasiLog;
use App\Models\OrangTua;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrAnakPresensiTest extends TestCase
{
    use RefreshDatabase;

    private User $guruUser;

    private User $adminUser;

    private User $ortuUser;

    private User $ortuLainUser;

    private Anak $anak;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name' => 'Admin TU',
            'email' => 'admin-qr@nibasa.id',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $this->guruUser = User::create([
            'name' => 'Guru Piket',
            'email' => 'guru-qr@nibasa.id',
            'password' => bcrypt('password123'),
            'role' => 'guru',
        ]);

        Karyawan::create([
            'user_id' => $this->guruUser->id,
            'nik' => 'GR-QR-01',
            'nama_lengkap' => 'Guru Piket',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);

        $this->ortuUser = User::create([
            'name' => 'Ibu Aisyah',
            'email' => 'aisyah-qr@nibasa.id',
            'password' => bcrypt('password123'),
            'role' => 'orang_tua',
        ]);

        $ortu = OrangTua::create([
            'user_id' => $this->ortuUser->id,
            'nama_lengkap' => 'Ibu Aisyah',
            'no_hp' => '081234567890',
            'alamat' => 'Ciledug',
            'domisili_kecamatan' => 'Karang Tengah',
        ]);

        $this->ortuLainUser = User::create([
            'name' => 'Ibu Lain',
            'email' => 'lain-qr@nibasa.id',
            'password' => bcrypt('password123'),
            'role' => 'orang_tua',
        ]);

        OrangTua::create([
            'user_id' => $this->ortuLainUser->id,
            'nama_lengkap' => 'Ibu Lain',
            'no_hp' => '081299998888',
            'alamat' => 'Cipondoh',
            'domisili_kecamatan' => 'Cipondoh',
        ]);

        $this->anak = Anak::create([
            'orang_tua_id' => $ortu->id,
            'kode_anak' => 'NBS-QR-001',
            'nama_lengkap' => 'Zayd Al-Fatih',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => now()->subYears(2),
            'kelompok_usia' => 'toddler',
            'paket_layanan' => 'fullday',
            'status' => 'aktif',
        ]);
    }

    public function test_anak_otomatis_mendapat_qr_token_dan_kartu_qr_bisa_diakses(): void
    {
        $this->assertNotEmpty($this->anak->qr_token);

        $this->actingAs($this->adminUser)
            ->get(route('admin.anak.kartu-qr', $this->anak))
            ->assertStatus(200)
            ->assertSee($this->anak->nama_lengkap);

        $this->actingAs($this->ortuUser)
            ->get(route('orang-tua.anak.kartu-qr', $this->anak))
            ->assertStatus(200)
            ->assertSee($this->anak->kode_anak);

        $this->actingAs($this->ortuLainUser)
            ->get(route('orang-tua.anak.kartu-qr', $this->anak))
            ->assertStatus(403);
    }

    public function test_pengasuh_dapat_scan_qr_anak_untuk_datang_dan_jemput(): void
    {
        $this->actingAs($this->guruUser)
            ->postJson(route('daycare.presensi-anak.scan-qr'), [
                'qr_token' => $this->anak->qr_token,
                'suhu_tubuh' => 36.4,
            ])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('mode', 'datang');

        $this->actingAs($this->guruUser)
            ->postJson(route('daycare.presensi-anak.scan-qr'), [
                'qr_token' => $this->anak->qr_token,
                'pengantar_penjemput' => 'Ayah Zayd',
            ])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('mode', 'jemput');

        $this->assertDatabaseHas('tb_presensi_anak', [
            'anak_id' => $this->anak->id,
            'status' => 'hadir',
            'penjemput' => 'Ayah Zayd',
        ]);
    }

    public function test_pengingat_tagihan_hanya_dikirim_melalui_email(): void
    {
        $tagihan = Tagihan::create([
            'kode_tagihan' => 'INV-TEST-001',
            'anak_id' => $this->anak->id,
            'orang_tua_id' => $this->anak->orang_tua_id,
            'bulan' => now()->month,
            'tahun' => now()->year,
            'paket_layanan' => 'fullday',
            'nominal' => 1500000,
            'biaya_tambahan' => 0,
            'total_tagihan' => 1500000,
            'tanggal_jatuh_tempo' => now()->addDays(5),
            'status' => 'belum_lunas',
        ]);

        $this->actingAs($this->adminUser)
            ->post(route('admin.tagihan.pengingat', $tagihan))
            ->assertRedirect();

        $this->assertDatabaseHas('tb_notifikasi_log', [
            'anak_id' => $this->anak->id,
            'jenis' => 'pengingat_tagihan',
            'channel' => 'email',
        ]);

        $this->assertEquals(0, NotifikasiLog::where('jenis', 'pengingat_tagihan')->where('channel', 'whatsapp')->count());
    }

    public function test_orang_tua_scan_qr_pintu_masuk_untuk_datang_dan_jemput_siswa(): void
    {
        $lokasi = LokasiKantor::create([
            'nama_lokasi' => 'Pintu Masuk Nibasa',
            'alamat' => 'CBD Ciledug',
            'latitude' => -6.2297,
            'longitude' => 106.7125,
            'radius_meter' => 100,
            'qr_token' => 'NBS-PINTU-MASUK-01',
            'is_active' => true,
        ]);

        $this->actingAs($this->ortuUser)
            ->get(route('orang-tua.presensi.scan'))
            ->assertStatus(200)
            ->assertSee('Scan QR Pintu Masuk Nibasa');

        // Scan luar radius ditolak
        $this->actingAs($this->ortuUser)
            ->postJson(route('orang-tua.presensi.proses-scan'), [
                'anak_id' => $this->anak->id,
                'qr_token' => $lokasi->qr_token,
                'latitude' => -6.3000,
                'longitude' => 106.8000,
            ])
            ->assertStatus(422)
            ->assertJsonPath('type', 'out_of_radius');

        // Scan orang tua lain ditolak 403
        $this->actingAs($this->ortuLainUser)
            ->postJson(route('orang-tua.presensi.proses-scan'), [
                'anak_id' => $this->anak->id,
                'qr_token' => $lokasi->qr_token,
                'latitude' => -6.2297,
                'longitude' => 106.7125,
            ])
            ->assertStatus(403);

        // Scan 1: Absen Masuk Siswa
        $this->actingAs($this->ortuUser)
            ->postJson(route('orang-tua.presensi.proses-scan'), [
                'anak_id' => $this->anak->id,
                'qr_token' => $lokasi->qr_token,
                'latitude' => -6.2297,
                'longitude' => 106.7125,
                'suhu_tubuh' => 36.5,
            ])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('mode', 'datang');

        // Scan 2: Absen Penjemputan Siswa
        $this->actingAs($this->ortuUser)
            ->postJson(route('orang-tua.presensi.proses-scan'), [
                'anak_id' => $this->anak->id,
                'qr_token' => $lokasi->qr_token,
                'latitude' => -6.2297,
                'longitude' => 106.7125,
                'pengantar_penjemput' => 'Ibu Aisyah',
            ])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('mode', 'jemput');

        $this->assertDatabaseHas('tb_presensi_anak', [
            'anak_id' => $this->anak->id,
            'status' => 'hadir',
            'penjemput' => 'Ibu Aisyah',
        ]);
    }
}

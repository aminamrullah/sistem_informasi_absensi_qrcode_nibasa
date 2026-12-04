<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\LokasiKantor;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AbsensiTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'ADM001',
            'nama_lengkap' => 'Admin Test',
            'jabatan' => 'admin',
            'status' => 'aktif',
        ]);

        return $user;
    }

    private function createKaryawanUser(): array
    {
        $shift = Shift::create([
            'nama_shift' => 'Pagi',
            'jam_masuk' => '07:00:00',
            'jam_keluar' => '15:00:00',
            'toleransi_terlambat_menit' => 15,
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Guru Test',
            'email' => 'guru@test.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'GR001',
            'nama_lengkap' => 'Guru Test',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);

        return [$user, $karyawan, $shift];
    }

    private function createPimpinanUser(): User
    {
        $user = User::create([
            'name' => 'Kepala Sekolah Test',
            'email' => 'pimpinan@test.com',
            'password' => bcrypt('password'),
            'role' => 'pimpinan',
        ]);

        Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'KS001',
            'nama_lengkap' => 'Kepala Sekolah Test',
            'jabatan' => 'pimpinan',
            'status' => 'aktif',
        ]);

        return $user;
    }

    /** @test */
    public function test_login_page_loads()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Nibasa Shibyan');
    }

    /*
    |--------------------------------------------------------------------------
    | KIOSK SCANNER LAMA (DIKOMEN / DECOMMISSIONED)
    | Fitur ini telah beralih ke Self-Service QR Scan Meja TU (SelfServiceAbsensiTest)
    |--------------------------------------------------------------------------
    */

    /*
    public function test_scan_page_loads_without_auth()
    {
        $response = $this->get('/scan');
        $response->assertStatus(200);
        $response->assertSee('Scanner Absensi');
    }
    */

    /** @test */
    public function test_admin_login_redirects_to_admin_dashboard()
    {
        $this->createAdminUser();

        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
    }

    /** @test */
    public function test_karyawan_login_redirects_to_karyawan_dashboard()
    {
        [$user] = $this->createKaryawanUser();

        $response = $this->post('/login', [
            'email' => 'guru@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/karyawan/dashboard');
    }

    /*
    public function test_scan_qr_masuk_berhasil()
    {
        [, $karyawan, $shift] = $this->createKaryawanUser();

        $response = $this->postJson('/api/absensi/scan', [
            'qr_token' => $karyawan->qr_token,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'masuk',
            ])
            ->assertJsonFragment(['karyawan' => 'Guru Test']);
    }

    public function test_scan_qr_ulang_sebelum_jam_pulang_meminta_konfirmasi()
    {
        Carbon::setTestNow('2026-11-07 08:00:00');

        [, $karyawan, $shift] = $this->createKaryawanUser();

        // 1. Scan Masuk
        $this->postJson('/api/absensi/scan', ['qr_token' => $karyawan->qr_token]);

        // 2. Scan ulang sebelum jam pulang (08:05:00, jam pulang 15:00) tanpa konfirmasi
        Carbon::setTestNow('2026-11-07 08:05:00');
        $response = $this->postJson('/api/absensi/scan', [
            'qr_token' => $karyawan->qr_token,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'konfirmasi_pulang',
                'needs_confirmation' => true,
            ]);

        // Pastikan waktu_keluar MASIH NULL (belum tercatat pulang)
        $absensi = Absensi::where('karyawan_id', $karyawan->id)->first();
        $this->assertNull($absensi->waktu_keluar);

        // 3. Scan ulang dengan konfirmasi_pulang = true
        $responseConfirm = $this->postJson('/api/absensi/scan', [
            'qr_token' => $karyawan->qr_token,
            'konfirmasi_pulang' => true,
        ]);

        $responseConfirm->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'keluar',
            ]);

        $absensi->refresh();
        $this->assertNotNull($absensi->waktu_keluar);

        // 4. Scan lagi setelah masuk dan keluar selesai -> warning
        $responseThird = $this->postJson('/api/absensi/scan', [
            'qr_token' => $karyawan->qr_token,
        ]);

        $responseThird->assertStatus(200)
            ->assertJson([
                'success' => false,
                'type' => 'warning',
            ]);

        Carbon::setTestNow();
    }

    public function test_scan_qr_otomatis_pulang_jika_sudah_masuk_jam_pulang()
    {
        Carbon::setTestNow('2026-11-07 07:00:00');
        [, $karyawan, $shift] = $this->createKaryawanUser();

        // 1. Masuk pagi
        $this->postJson('/api/absensi/scan', ['qr_token' => $karyawan->qr_token]);

        // 2. Scan saat sudah jam pulang (15:05:00, shift pulang 15:00:00)
        Carbon::setTestNow('2026-11-07 15:05:00');
        $response = $this->postJson('/api/absensi/scan', [
            'qr_token' => $karyawan->qr_token,
        ]);

        // Langsung terdeteksi pulang tanpa perlu konfirmasi
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'keluar',
            ]);

        $absensi = Absensi::where('karyawan_id', $karyawan->id)->first();
        $this->assertNotNull($absensi->waktu_keluar);

        Carbon::setTestNow();
    }
    */

    /** @test */
    public function test_karyawan_nonaktif_tidak_bisa_login()
    {
        [$user, $karyawan] = $this->createKaryawanUser();
        $karyawan->update(['status' => 'nonaktif']);

        $response = $this->post('/login', [
            'email' => 'guru@test.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /** @test */
    public function test_security_headers_present()
    {
        $response = $this->get('/login');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /*
    public function test_scan_qr_token_tidak_valid()
    {
        $response = $this->postJson('/api/absensi/scan', [
            'qr_token' => 'token-tidak-valid-xxxxxxxxxxx',
        ]);

        $response->assertStatus(422)
            ->assertJson(['success' => false]);
    }
    */

    /** @test */
    public function test_admin_bisa_akses_dashboard()
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin');
    }

    /** @test */
    public function test_karyawan_tidak_bisa_akses_admin_dashboard()
    {
        [$user] = $this->createKaryawanUser();

        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    /** @test */
    public function test_admin_tidak_bisa_akses_karyawan_dashboard()
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->get('/karyawan/dashboard');
        $response->assertStatus(403);
    }

    /** @test */
    public function test_karyawan_qr_token_unik()
    {
        [, $karyawan1] = $this->createKaryawanUser();

        $user2 = User::create([
            'name' => 'Guru 2',
            'email' => 'guru2@test.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);
        $karyawan2 = Karyawan::create([
            'user_id' => $user2->id,
            'nik' => 'GR002',
            'nama_lengkap' => 'Guru 2',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);

        $this->assertNotEquals($karyawan1->qr_token, $karyawan2->qr_token);
    }

    /** @test */
    public function test_pimpinan_login_redirects_to_admin_dashboard()
    {
        $this->createPimpinanUser();

        $response = $this->post('/login', [
            'email' => 'pimpinan@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
    }

    /** @test */
    public function test_pimpinan_bisa_akses_dashboard_dan_kinerja()
    {
        $pimpinan = $this->createPimpinanUser();

        $response = $this->actingAs($pimpinan)->get('/admin/dashboard');
        $response->assertStatus(200);

        $responseKinerja = $this->actingAs($pimpinan)->get('/admin/kinerja');
        $responseKinerja->assertStatus(200);
    }

    /** @test */
    public function test_admin_bisa_create_karyawan_dengan_foto_dan_role_pimpinan()
    {
        Storage::fake('public');
        $admin = $this->createAdminUser();

        $fakePhoto = UploadedFile::fake()->image('kepala_sekolah.jpg', 300, 300);

        $response = $this->actingAs($admin)->post('/admin/karyawan', [
            'nik' => 'KS999',
            'nama_lengkap' => 'Dr. H. Ahmad Fauzi',
            'jabatan' => 'pimpinan',
            'divisi' => 'Pimpinan Lembaga',
            'no_hp' => '081233445566',
            'tanggal_bergabung' => '2024-01-10',
            'email' => 'ahmad.fauzi@test.com',
            'password' => 'password123',
            'foto' => $fakePhoto,
        ]);

        $response->assertRedirect('/admin/karyawan');
        $this->assertDatabaseHas('tb_user', [
            'email' => 'ahmad.fauzi@test.com',
            'role' => 'pimpinan',
        ]);

        $karyawan = Karyawan::where('nik', 'KS999')->first();
        $this->assertNotNull($karyawan);
        $this->assertEquals('pimpinan', $karyawan->jabatan);
        $this->assertNotNull($karyawan->foto);
        Storage::disk('public')->assertExists($karyawan->foto);
    }

    /** @test */
    public function test_admin_bisa_update_karyawan_dan_ganti_foto()
    {
        Storage::fake('public');
        $admin = $this->createAdminUser();
        [, $karyawan] = $this->createKaryawanUser();

        $newPhoto = UploadedFile::fake()->image('guru_updated.jpg', 300, 300);

        $response = $this->actingAs($admin)->put("/admin/karyawan/{$karyawan->id}", [
            'nik' => $karyawan->nik,
            'nama_lengkap' => 'Guru Test Updated',
            'jabatan' => 'guru',
            'divisi' => 'Kelas Madya',
            'no_hp' => '0899999999',
            'status' => 'aktif',
            'foto' => $newPhoto,
        ]);

        $response->assertRedirect('/admin/karyawan');

        $karyawan->refresh();
        $this->assertEquals('Guru Test Updated', $karyawan->nama_lengkap);
        $this->assertNotNull($karyawan->foto);
        Storage::disk('public')->assertExists($karyawan->foto);
    }

    /** @test */
    public function test_admin_bisa_akses_halaman_scanner_dan_absen_masuk()
    {
        $admin = $this->createAdminUser();
        $lokasi = LokasiKantor::create([
            'nama_lokasi' => 'Meja TU Nibasa',
            'qr_token' => 'TU-NIBASA-MEJA-UTAMA-2026',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
            'radius_meter' => 25,
            'is_active' => true,
        ]);
        Shift::create([
            'nama_shift' => 'Pagi',
            'jam_masuk' => '07:00:00',
            'jam_keluar' => '15:00:00',
            'toleransi_terlambat_menit' => 15,
            'is_active' => true,
        ]);

        // 1. Admin bisa akses halaman scanner
        $response = $this->actingAs($admin)->get('/karyawan/absensi');
        $response->assertStatus(200);
        $response->assertSee('Admin Test');

        // 2. Admin bisa submit scan absensi Meja TU
        $responseScan = $this->actingAs($admin)->postJson('/karyawan/absensi/proses', [
            'qr_token' => 'TU-NIBASA-MEJA-UTAMA-2026',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
        ]);

        $responseScan->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'masuk',
            ]);

        $this->assertDatabaseHas('tb_absensi', [
            'karyawan_id' => $admin->karyawan->id,
            'status' => 'hadir',
        ]);
    }

    /** @test */
    public function test_pimpinan_bisa_akses_halaman_scanner_dan_absen_masuk()
    {
        $pimpinan = $this->createPimpinanUser();
        LokasiKantor::create([
            'nama_lokasi' => 'Meja TU Nibasa',
            'qr_token' => 'TU-NIBASA-MEJA-UTAMA-2026',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
            'radius_meter' => 25,
            'is_active' => true,
        ]);
        Shift::create([
            'nama_shift' => 'Pagi',
            'jam_masuk' => '07:00:00',
            'jam_keluar' => '15:00:00',
            'toleransi_terlambat_menit' => 15,
            'is_active' => true,
        ]);

        // 1. Pimpinan bisa akses halaman scanner
        $response = $this->actingAs($pimpinan)->get('/karyawan/absensi');
        $response->assertStatus(200);
        $response->assertSee('Kepala Sekolah Test');

        // 2. Pimpinan bisa submit scan absensi Meja TU
        $responseScan = $this->actingAs($pimpinan)->postJson('/karyawan/absensi/proses', [
            'qr_token' => 'TU-NIBASA-MEJA-UTAMA-2026',
            'latitude' => -6.20880000,
            'longitude' => 106.84560000,
        ]);

        $responseScan->assertStatus(200)
            ->assertJson([
                'success' => true,
                'type' => 'masuk',
            ]);

        $this->assertDatabaseHas('tb_absensi', [
            'karyawan_id' => $pimpinan->karyawan->id,
            'status' => 'hadir',
        ]);
    }

    /** @test */
    public function test_admin_dashboard_menampilkan_widget_presensi_pribadi()
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Presensi Saya Hari Ini');
        $response->assertSee('Buka Kamera Absen Masuk');
    }
}

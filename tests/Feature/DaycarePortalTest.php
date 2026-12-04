<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\Karyawan;
use App\Models\NotifikasiLog;
use App\Models\OrangTua;
use App\Models\Pendaftaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Services\TagihanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DaycarePortalTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Daycare',
            'email' => 'admin@daycare.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    private function createGuru(): array
    {
        $user = User::create([
            'name' => 'Pengasuh Siti',
            'email' => 'siti@daycare.test',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        $karyawan = Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'GR010',
            'nama_lengkap' => 'Pengasuh Siti',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);

        return [$user, $karyawan];
    }

    private function createOrangTuaDenganAnak(string $email = 'ortu@daycare.test', string $kodeAnak = 'ANK-2026-901'): array
    {
        $user = User::create([
            'name' => 'Orang Tua Test',
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => 'orang_tua',
        ]);

        $ortu = OrangTua::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Orang Tua Test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Tebet No. 1',
            'domisili_kecamatan' => 'Tebet',
            'hubungan' => 'ibu',
        ]);

        $anak = Anak::create([
            'orang_tua_id' => $ortu->id,
            'kode_anak' => $kodeAnak,
            'nama_lengkap' => 'Anak '.$kodeAnak,
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => now()->subMonths(24)->toDateString(),
            'kelompok_usia' => 'toddler',
            'paket_layanan' => 'fullday',
            'domisili_kecamatan' => 'Tebet',
            'consent_foto_web' => true,
            'consent_data_medis' => true,
            'status' => 'aktif',
        ]);

        return [$user, $ortu, $anak];
    }

    public function test_halaman_publik_dan_legal_uu_pdp_dapat_diakses(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Nibasa Shibyan');
        $this->get('/pendaftaran')->assertStatus(200)->assertSee('UU PDP');
        $this->get('/kebijakan-privasi')->assertStatus(200)->assertSee('UU No. 27 Tahun 2022');
        $this->get('/syarat-ketentuan')->assertStatus(200)->assertSee('Syarat Ketentuan');
    }

    public function test_pendaftaran_online_wajib_menyetujui_consent_uu_pdp(): void
    {
        $response = $this->post('/pendaftaran', [
            'nama_orang_tua' => 'Budi Santoso',
            'email_orang_tua' => 'budi.ortu@test.com',
            'no_hp_orang_tua' => '081299887766',
            'alamat' => 'Jl. Mampang No. 10',
            'domisili_kecamatan' => 'Mampang Prapatan',
            'hubungan' => 'ayah',
            'nama_anak' => 'Raka Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir_anak' => '2024-06-01',
            'paket_layanan' => 'fullday',
            // consent_privasi_uupdp tidak dicentang
        ]);

        $response->assertSessionHasErrors('consent_privasi_uupdp');
        $this->assertDatabaseCount('tb_pendaftaran', 0);
    }

    public function test_pendaftaran_online_valid_tersimpan_dan_bisa_diapprove_admin(): void
    {
        $response = $this->post('/pendaftaran', [
            'nama_orang_tua' => 'Ibu Dina',
            'email_orang_tua' => 'dina.ortu@test.com',
            'no_hp_orang_tua' => '081233445566',
            'alamat' => 'Jl. Pancoran Barat No. 4',
            'domisili_kecamatan' => 'Pancoran',
            'hubungan' => 'ibu',
            'nama_anak' => 'Laila Dina',
            'jenis_kelamin' => 'P',
            'tanggal_lahir_anak' => now()->subMonths(20)->toDateString(),
            'paket_layanan' => 'reguler',
            'alergi_catatan_medis' => 'Alergi kacang',
            'consent_privasi_uupdp' => '1',
            'consent_foto_publikasi' => '1',
        ]);

        $pendaftaran = Pendaftaran::first();
        $this->assertNotNull($pendaftaran);
        $this->assertTrue($pendaftaran->consent_privasi_uupdp);
        $this->assertTrue($pendaftaran->consent_foto_publikasi);
        $response->assertRedirect('/pendaftaran/cek?kode='.$pendaftaran->kode_pendaftaran);

        // Admin approve pendaftaran -> akun orang_tua & anak otomatis dibuat
        $admin = $this->createAdmin();
        $approveResponse = $this->actingAs($admin)->post("/admin/pendaftaran/{$pendaftaran->id}/approve");
        $approveResponse->assertSessionHas('success');

        $this->assertDatabaseHas('tb_user', [
            'email' => 'dina.ortu@test.com',
            'role' => 'orang_tua',
        ]);
        $this->assertDatabaseHas('tb_anak', [
            'nama_lengkap' => 'Laila Dina',
            'paket_layanan' => 'reguler',
            'consent_foto_web' => 1,
        ]);
    }

    public function test_pengasuh_bisa_input_presensi_aktivitas_tumbuh_kembang_dan_kirim_notifikasi(): void
    {
        [$guru] = $this->createGuru();
        [, , $anak] = $this->createOrangTuaDenganAnak();

        // 1. Presensi anak
        $this->actingAs($guru)->post('/daycare/presensi-anak', [
            'anak_id' => $anak->id,
            'tanggal' => today()->toDateString(),
            'jam_datang' => '07:45',
            'pengantar' => 'Ibu',
            'status' => 'hadir',
            'suhu_tubuh' => 36.5,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('tb_presensi_anak', [
            'anak_id' => $anak->id,
            'status' => 'hadir',
        ]);

        // 2. Pengingat jemput WA & Email
        $this->actingAs($guru)->post("/daycare/presensi-anak/{$anak->id}/pengingat-jemput")
            ->assertSessionHas('success');

        $this->assertEquals(2, NotifikasiLog::where('anak_id', $anak->id)->where('jenis', 'pengingat_jemput')->count());

        // 3. Buku Penghubung
        $this->actingAs($guru)->post('/daycare/aktivitas-anak', [
            'anak_id' => $anak->id,
            'tanggal' => today()->toDateString(),
            'waktu' => '11:30',
            'kategori' => 'makan',
            'judul' => 'Makan Siang',
            'deskripsi' => 'Habis 1 porsi penuh',
            'mood' => 'ceria',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('tb_aktivitas_anak', [
            'anak_id' => $anak->id,
            'judul' => 'Makan Siang',
        ]);

        // 4. Growth Tracker
        $this->actingAs($guru)->post('/daycare/tumbuh-kembang', [
            'anak_id' => $anak->id,
            'tanggal_ukur' => today()->toDateString(),
            'berat_badan_kg' => 12.2,
            'tinggi_badan_cm' => 86.0,
            'lingkar_kepala_cm' => 47.0,
            'catatan_perkembangan' => 'Motorik aktif',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('tb_tumbuh_kembang', [
            'anak_id' => $anak->id,
            'berat_badan_kg' => 12.2,
        ]);
    }

    public function test_billing_private_storage_isolasi_orang_tua_dan_pencabutan_consent_uupdp(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        [$userA, $ortuA, $anakA] = $this->createOrangTuaDenganAnak('ortua@test.com', 'ANK-2026-901');
        [$userB, , $anakB] = $this->createOrangTuaDenganAnak('ortub@test.com', 'ANK-2026-902');

        // Admin generate tagihan
        $this->actingAs($admin)->post('/admin/tagihan/generate', [
            'bulan' => 11,
            'tahun' => 2026,
        ])->assertSessionHas('success');

        $tagihanA = Tagihan::where('anak_id', $anakA->id)->firstOrFail();

        // Orang tua A login diarahkan ke portal orang tua
        $this->actingAs($userA)->get('/orang-tua/dashboard')->assertStatus(200)->assertSee($anakA->nama_lengkap);

        // Orang tua A unggah bukti bayar -> tersimpan di private disk (local)
        $file = UploadedFile::fake()->image('bukti.jpg');
        $this->actingAs($userA)->post("/orang-tua/tagihan/{$tagihanA->id}/bayar", [
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_bayar' => $file,
        ])->assertSessionHas('success');

        $tagihanA->refresh();
        $this->assertEquals('menunggu_verifikasi', $tagihanA->status);
        Storage::disk('local')->assertExists($tagihanA->bukti_bayar);

        // Pemilik (A) & Admin bisa mengakses file privat, Orang Tua B ditolak (403)
        $this->actingAs($userA)->get("/files/tagihan/{$tagihanA->id}/bukti")->assertStatus(200);
        $this->actingAs($admin)->get("/files/tagihan/{$tagihanA->id}/bukti")->assertStatus(200);
        $this->actingAs($userB)->get("/files/tagihan/{$tagihanA->id}/bukti")->assertStatus(403);

        // Orang Tua B dilarang unduh invoice atau rapor PDF anak A (IDOR protection)
        $this->actingAs($userB)->get("/orang-tua/tagihan/{$tagihanA->id}/invoice-pdf")->assertStatus(403);
        $this->actingAs($userB)->get("/orang-tua/anak/{$anakA->id}/export-pdf")->assertStatus(403);

        // Orang Tua A mencabut persetujuan publikasi foto UU PDP
        $this->actingAs($userA)->put("/orang-tua/anak/{$anakA->id}/consent", [
            // unchecked
        ])->assertSessionHas('success');

        $this->assertFalse($anakA->fresh()->consent_foto_web);

        // Unduh PDF milik sendiri berhasil
        $pdfRes = $this->actingAs($userA)->get("/orang-tua/tagihan/{$tagihanA->id}/invoice-pdf");
        $pdfRes->assertStatus(200);
        $pdfRes->assertHeader('content-type', 'application/pdf');
    }

    public function test_database_seeder_mengisi_seluruh_data_daycare_dengan_benar(): void
    {
        $this->seed();

        $this->assertDatabaseHas('tb_user', ['email' => 'orangtua@nibasa.id', 'role' => 'orang_tua']);
        $this->assertTrue(Anak::count() >= 15);
        $this->assertTrue(Tagihan::count() >= 15);
    }

    public function test_tarif_tagihan_sesuai_rincian_biaya_resmi_nibasa_berdasarkan_usia(): void
    {
        $service = app(TagihanService::class);

        $this->assertEquals(2000000, $service->nominalPaket('fullday', 8));  // Bayi 3 bln - 1 thn
        $this->assertEquals(1500000, $service->nominalPaket('fullday', 28)); // 2 - 4 thn
        $this->assertEquals(1200000, $service->nominalPaket('fullday', 75)); // 6 - 7 thn
        $this->assertEquals(1200000, $service->nominalPaket('halfday', 24)); // 2 - 4 thn
        $this->assertEquals(900000, $service->nominalPaket('halfday', 54));  // 4 - 7 thn
    }
}

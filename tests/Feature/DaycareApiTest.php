<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\Karyawan;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DaycareApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_membutuhkan_bearer_token_yang_valid(): void
    {
        $this->getJson('/api/v1/anak')->assertStatus(401);
        $this->getJson('/api/v1/anak', ['Authorization' => 'Bearer token-palsu'])->assertStatus(401);
    }

    public function test_alur_lengkap_api_login_pengasuh_orang_tua_dan_dataset(): void
    {
        $admin = User::create([
            'name' => 'Admin API',
            'email' => 'adminapi@nibasa.id',
            'password' => bcrypt('secret123'),
            'role' => 'admin',
        ]);

        $guru = User::create([
            'name' => 'Guru API',
            'email' => 'guruapi@nibasa.id',
            'password' => bcrypt('secret123'),
            'role' => 'guru',
        ]);
        Karyawan::create([
            'user_id' => $guru->id,
            'nik' => 'GR888',
            'nama_lengkap' => 'Guru API',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);

        $ortuUser = User::create([
            'name' => 'Ortu API',
            'email' => 'ortuapi@nibasa.id',
            'password' => bcrypt('secret123'),
            'role' => 'orang_tua',
        ]);
        $ortu = OrangTua::create([
            'user_id' => $ortuUser->id,
            'nama_lengkap' => 'Ortu API',
            'no_hp' => '081200001111',
            'alamat' => 'Tebet',
            'domisili_kecamatan' => 'Tebet',
        ]);
        $anakSendiri = Anak::create([
            'orang_tua_id' => $ortu->id,
            'kode_anak' => 'ANK-API-001',
            'nama_lengkap' => 'Anak Sendiri',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => now()->subMonths(24)->toDateString(),
            'kelompok_usia' => 'toddler',
            'paket_layanan' => 'fullday',
            'domisili_kecamatan' => 'Tebet',
            'status' => 'aktif',
        ]);

        $ortuLain = OrangTua::create([
            'user_id' => User::create([
                'name' => 'Ortu Lain',
                'email' => 'ortulain@nibasa.id',
                'password' => bcrypt('secret123'),
                'role' => 'orang_tua',
            ])->id,
            'nama_lengkap' => 'Ortu Lain',
            'no_hp' => '081200002222',
            'alamat' => 'Pancoran',
            'domisili_kecamatan' => 'Pancoran',
        ]);
        Anak::create([
            'orang_tua_id' => $ortuLain->id,
            'kode_anak' => 'ANK-API-002',
            'nama_lengkap' => 'Anak Orang Lain',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => now()->subMonths(18)->toDateString(),
            'kelompok_usia' => 'toddler',
            'paket_layanan' => 'halfday',
            'domisili_kecamatan' => 'Pancoran',
            'status' => 'aktif',
        ]);

        // 1. Login API Guru
        $loginGuru = $this->postJson('/api/v1/login', [
            'email' => 'guruapi@nibasa.id',
            'password' => 'secret123',
        ])->assertStatus(200);
        $tokenGuru = $loginGuru->json('data.token');

        // 2. Guru POST aktivitas harian
        $this->withHeader('Authorization', 'Bearer '.$tokenGuru)
            ->postJson('/api/v1/aktivitas-anak', [
                'anak_id' => $anakSendiri->id,
                'tanggal' => today()->toDateString(),
                'waktu' => '10:00',
                'kategori' => 'kegiatan',
                'judul' => 'Bermain Balok Kayu',
                'deskripsi' => 'Melatih motorik halus.',
                'mood' => 'aktif',
            ])->assertStatus(201);

        // 3. Login API Orang Tua
        $loginOrtu = $this->postJson('/api/v1/login', [
            'email' => 'ortuapi@nibasa.id',
            'password' => 'secret123',
        ])->assertStatus(200);
        $tokenOrtu = $loginOrtu->json('data.token');

        // Orang Tua hanya melihat anaknya sendiri & dilarang POST presensi anak
        $listAnakOrtu = $this->withHeader('Authorization', 'Bearer '.$tokenOrtu)
            ->getJson('/api/v1/anak')
            ->assertStatus(200);
        $this->assertCount(1, $listAnakOrtu->json('data'));
        $this->assertEquals('ANK-API-001', $listAnakOrtu->json('data.0.kode_anak'));

        $this->withHeader('Authorization', 'Bearer '.$tokenOrtu)
            ->postJson('/api/v1/presensi-anak', [
                'anak_id' => $anakSendiri->id,
                'tanggal' => today()->toDateString(),
                'status' => 'hadir',
            ])->assertStatus(403);

        // 4. Admin akses dataset Data Mining
        $loginAdmin = $this->postJson('/api/v1/login', [
            'email' => 'adminapi@nibasa.id',
            'password' => 'secret123',
        ])->assertStatus(200);
        $tokenAdmin = $loginAdmin->json('data.token');

        $this->withHeader('Authorization', 'Bearer '.$tokenAdmin)
            ->getJson('/api/v1/dataset/operasional-anak')
            ->assertStatus(200)
            ->assertJsonPath('total_records', 2);
    }
}

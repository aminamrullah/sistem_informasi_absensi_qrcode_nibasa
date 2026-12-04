<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilKaryawanTest extends TestCase
{
    use RefreshDatabase;

    private function createKaryawan(): User
    {
        $user = User::create([
            'name' => 'Guru Dewi',
            'email' => 'dewi@nibasa.id',
            'password' => bcrypt('password123'),
            'role' => 'guru',
        ]);

        Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'GR777',
            'nama_lengkap' => 'Guru Dewi',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);

        return $user;
    }

    public function test_halaman_profil_bisa_diakses_karyawan()
    {
        $user = $this->createKaryawan();

        $response = $this->actingAs($user)->get('/karyawan/profil');
        $response->assertStatus(200);
        $response->assertSee('Ubah Biodata Diri');
        $response->assertSee('Ganti Password');
        $response->assertSee('Guru Dewi');
    }

    public function test_karyawan_bisa_update_biodata()
    {
        $user = $this->createKaryawan();

        $response = $this->actingAs($user)->put('/karyawan/profil', [
            'nama_lengkap' => 'Guru Dewi Sartika, S.Pd',
            'email' => 'dewisartika@nibasa.id',
            'no_hp' => '081234567899',
        ]);

        $response->assertRedirect('/karyawan/profil');

        $this->assertDatabaseHas('tb_karyawan', [
            'user_id' => $user->id,
            'nama_lengkap' => 'Guru Dewi Sartika, S.Pd',
            'no_hp' => '081234567899',
        ]);

        $this->assertDatabaseHas('tb_user', [
            'id' => $user->id,
            'email' => 'dewisartika@nibasa.id',
            'name' => 'Guru Dewi Sartika, S.Pd',
        ]);
    }

    public function test_karyawan_bisa_update_password_lewat_halaman_profil()
    {
        $user = $this->createKaryawan();

        $response = $this->actingAs($user)->put('/karyawan/profil/password', [
            'password_lama' => 'password123',
            'password' => 'newsecretpassword123',
            'password_confirmation' => 'newsecretpassword123',
        ]);

        $response->assertRedirect('/karyawan/profil');
        $this->assertTrue(Hash::check('newsecretpassword123', $user->fresh()->password));
    }
}

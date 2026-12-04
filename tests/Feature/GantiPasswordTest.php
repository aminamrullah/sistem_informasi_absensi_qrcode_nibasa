<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GantiPasswordTest extends TestCase
{
    use RefreshDatabase;

    private function createKaryawan(): User
    {
        $user = User::create([
            'name' => 'Guru Test',
            'email' => 'guru@test.com',
            'password' => bcrypt('password123'),
            'role' => 'guru',
        ]);

        Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'GR001',
            'nama_lengkap' => 'Guru Test',
            'jabatan' => 'guru',
            'status' => 'aktif',
        ]);

        return $user;
    }

    /** @test */
    public function test_halaman_ganti_password_bisa_diakses_karyawan()
    {
        $user = $this->createKaryawan();

        $response = $this->actingAs($user)->get('/karyawan/ganti-password');
        $response->assertStatus(200);
        $response->assertSee('Ganti Password');
    }

    /** @test */
    public function test_karyawan_bisa_ganti_password()
    {
        $user = $this->createKaryawan();

        $response = $this->actingAs($user)->put('/karyawan/ganti-password', [
            'password_lama' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect('/karyawan/dashboard');
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    /** @test */
    public function test_ganti_password_gagal_jika_password_lama_salah()
    {
        $user = $this->createKaryawan();

        $response = $this->actingAs($user)->put('/karyawan/ganti-password', [
            'password_lama' => 'salah123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors(['password_lama']);
        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
    }

    /** @test */
    public function test_ganti_password_gagal_jika_konfirmasi_tidak_cocok()
    {
        $user = $this->createKaryawan();

        $response = $this->actingAs($user)->put('/karyawan/ganti-password', [
            'password_lama' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'berbeda456',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function test_admin_tidak_bisa_akses_halaman_ganti_password_karyawan()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/karyawan/ganti-password');
        $response->assertStatus(403);
    }
}

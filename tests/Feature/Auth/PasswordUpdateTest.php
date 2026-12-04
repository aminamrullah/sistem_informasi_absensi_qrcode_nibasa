<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/**
 * Password update menggunakan route /password (Breeze default).
 * Di Nibasa Absensi, karyawan ganti password via /karyawan/ganti-password
 */
class PasswordUpdateTest extends TestCase
{
    public function test_password_update_skipped(): void
    {
        $this->markTestSkipped('Gunakan test di KaryawanPasswordTest untuk fitur ganti password Nibasa.');
    }
}

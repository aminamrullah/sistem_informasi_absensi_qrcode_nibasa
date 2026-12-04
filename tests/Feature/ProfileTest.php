<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Profile page (Breeze default) tidak digunakan di Nibasa Absensi.
 * Admin mengelola user, tidak ada self-service profile edit.
 */
class ProfileTest extends TestCase
{
    public function test_profile_not_used(): void
    {
        $this->markTestSkipped('Halaman /profile tidak digunakan di aplikasi Nibasa Absensi.');
    }
}

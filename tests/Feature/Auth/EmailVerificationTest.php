<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/**
 * Email verification dinonaktifkan di aplikasi Nibasa Absensi.
 * User tidak perlu verifikasi email (internal app).
 */
class EmailVerificationTest extends TestCase
{
    public function test_email_verification_not_required(): void
    {
        $this->markTestSkipped('Email verification tidak digunakan di aplikasi internal Nibasa.');
    }
}

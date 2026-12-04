<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/**
 * Reset password via email tidak dikonfigurasi di Nibasa Absensi.
 * Admin mereset password langsung via dashboard admin.
 */
class PasswordResetTest extends TestCase
{
    public function test_password_reset_not_configured(): void
    {
        $this->markTestSkipped('Password reset via email tidak digunakan. Admin mereset password via panel admin.');
    }
}

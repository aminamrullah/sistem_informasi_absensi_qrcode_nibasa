<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/**
 * Password confirmation screen tidak digunakan di Nibasa Absensi.
 */
class PasswordConfirmationTest extends TestCase
{
    public function test_password_confirmation_not_used(): void
    {
        $this->markTestSkipped('Password confirmation screen tidak digunakan di aplikasi Nibasa.');
    }
}

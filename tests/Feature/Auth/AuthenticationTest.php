<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/**
 * Test login dasar — lihat AbsensiTest.php untuk test login role-based Nibasa.
 */
class AuthenticationTest extends TestCase
{
    public function test_authentication_covered_by_absensi_test(): void
    {
        $this->markTestSkipped('Login test sudah tercakup di AbsensiTest (role-based redirect).');
    }
}

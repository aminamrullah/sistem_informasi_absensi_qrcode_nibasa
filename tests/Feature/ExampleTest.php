<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_root_displays_public_daycare_website(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Nibasa Shibyan');
        $response->assertSee('Daftar Anak Online');
    }

    /** @test */
    public function test_login_page_returns_200(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * @test
     * Scanner tablet lama dinonaktifkan karena beralih ke self-service QR Meja TU
     */
    /*
    public function test_scan_page_returns_200(): void
    {
        $response = $this->get('/scan');
        $response->assertStatus(200);
    }
    */
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Verifikasi seluruh halaman frontend (web routes) dapat diakses dengan status 200.
     */
    public function test_frontend_pages_return_successful_response(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('FlipPlay');
        $this->get('/login')->assertStatus(200)->assertSee('Masuk ke FlipPlay');
        $this->get('/register')->assertStatus(200)->assertSee('Daftar Akun FlipPlay');
        $this->get('/my-collection')->assertStatus(200)->assertSee('Koleksi Media Saya');
        $this->get('/creator-studio')->assertStatus(200)->assertSee('Creator Studio');
    }
}

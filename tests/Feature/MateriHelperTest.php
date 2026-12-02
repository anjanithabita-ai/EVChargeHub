<?php

namespace Tests\Feature;

use Tests\TestCase;

class MateriHelperTest extends TestCase
{
    /**
     * Menguji halaman login dapat dibuka.
     */
    public function test_halaman_login_dapat_dibuka(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /**
     * Menguji login ditolak jika username dan password kosong.
     */
    public function test_login_gagal_jika_username_dan_password_kosong(): void
    {
        $response = $this->post('/login', [
            'username' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors([
            'username',
            'password',
        ]);

        $this->assertGuest();
    }
}

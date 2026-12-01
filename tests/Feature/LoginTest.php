<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat data pengguna untuk pengujian.
     */
    private function buatUser(string $role = 'user'): User
    {
        return User::create([
            'nama' => 'Pengguna Testing',
            'username' => 'testing_' . $role,
            'email' => 'testing_' . $role . '@evchargehub.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * 1. Login gagal jika validasi tidak memenuhi.
     */
    public function test_login_gagal_jika_validasi_tidak_memenuhi(): void
    {
        $response = $this->post('/login', [
            'username' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors([
            'username',
            'password',
        ]);
    }

    /**
     * 2. Login gagal jika username tidak ditemukan.
     */
    public function test_login_gagal_jika_username_tidak_ditemukan(): void
    {
        $response = $this->post('/login', [
            'username' => 'username_tidak_ada',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    /**
     * 3. Login gagal jika password salah.
     */
    public function test_login_gagal_jika_password_salah(): void
    {
        $user = $this->buatUser('user');

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password_salah',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    /**
     * 4. Login berhasil sebagai user.
     */
    public function test_login_berhasil_sebagai_user(): void
    {
        $user = $this->buatUser('user');

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 5. Login berhasil sebagai operator.
     */
    public function test_login_berhasil_sebagai_operator(): void
    {
        $user = $this->buatUser('operator');

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('operator.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 6. Login berhasil sebagai admin.
     */
    public function test_login_berhasil_sebagai_admin(): void
    {
        $user = $this->buatUser('admin');

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}

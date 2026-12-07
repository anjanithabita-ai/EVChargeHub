<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'nama'        => 'Andi Pratama',
            'username'    => 'andi_' . Str::uuid(),
            'email'       => 'andi_' . Str::uuid() . '@example.com',
            'password'    => 'password123',
            'role'        => 'user',
            'status_akun' => 'aktif',
        ], $overrides));
    }

    public function test_login_gagal_jika_validasi_tidak_memenuhi(): void
    {
        $response = $this->from(route('login'))
            ->post(route('login'), [
                'username' => '',
                'password' => '',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username', 'password']);
        $this->assertGuest();
    }

    public function test_login_gagal_jika_username_tidak_ditemukan(): void
    {
        $response = $this->from(route('login'))
            ->post(route('login'), [
                'username' => 'username_tidak_ada',
                'password' => 'password123',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username']);
        $this->assertGuest();
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $username = 'user_test_' . Str::uuid();

        $this->createUser([
            'username' => $username,
            'email'    => $username . '@example.com',
        ]);

        $response = $this->from(route('login'))
            ->post(route('login'), [
                'username' => $username,
                'password' => 'password_salah',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username']);
        $this->assertGuest();
    }

    public function test_login_berhasil_sebagai_user(): void
    {
        $username = 'user_test_' . Str::uuid();

        $user = $this->createUser([
            'nama'     => 'Pengguna Testing',
            'username' => $username,
            'email'    => $username . '@example.com',
            'role'     => 'user',
        ]);

        $response = $this->post(route('login'), [
            'username' => $username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_berhasil_sebagai_operator(): void
    {
        $username = 'operator_test_' . Str::uuid();

        $operator = $this->createUser([
            'nama'     => 'Anton Supriadi',
            'username' => $username,
            'email'    => $username . '@example.com',
            'role'     => 'operator',
        ]);

        $response = $this->post(route('login'), [
            'username' => $username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('operator.dashboard'));
        $this->assertAuthenticatedAs($operator);
    }

    public function test_login_berhasil_sebagai_admin(): void
    {
        $username = 'admin_test_' . Str::uuid();

        $admin = $this->createUser([
            'nama'     => 'Admin Testing',
            'username' => $username,
            'email'    => $username . '@example.com',
            'role'     => 'admin',
        ]);

        $response = $this->post(route('login'), [
            'username' => $username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
}
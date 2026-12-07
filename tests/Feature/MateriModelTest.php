<?php

namespace Tests\Feature\Driver;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MateriModelTest extends TestCase
{
    use RefreshDatabase;
    // Jika langsung mencoba di DB utama yang sudah ada datanya, ganti
    // baris di atas menjadi:
    // use DatabaseTransactions;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createUser(array $overrides = []): User
    {
        $role = $overrides['role'] ?? Role::DRIVER;
        unset($overrides['role']);

        $factory = match ($role) {
            Role::ADMIN => User::factory()->admin(),
            Role::OPERATOR => User::factory()->operator(),
            default => User::factory()->driver()->terverifikasi(),
        };

        return $factory->create(array_merge([
            'nama' => 'Andi Pratama',
            'email' => 'pengguna@example.com',
            'password' => Hash::make('password123'),
            'status_akun' => 'aktif',
        ], $overrides));
    }

    // 1. Test bawaan
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    // 2. Validasi input gagal
    public function test_login_gagal_jika_validasi_tidak_memenuhi(): void
    {
        $response = $this->from(route('login'))->post(route('login'), [
            'login' => '',
            'password' => '',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['login', 'password']);
        $this->assertGuest();
    }

    // 3. Email tidak ditemukan
    public function test_login_gagal_jika_email_tidak_ditemukan(): void
    {
        $response = $this->from(route('login'))->post(route('login'), [
            'login' => 'tidakada@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'login' => 'Email/nomor telepon atau password salah, atau akun tidak aktif.',
        ]);
        $this->assertGuest();
    }

    // 4. Password salah
    public function test_login_gagal_jika_password_salah(): void
    {
        $this->createUser([
            'email' => 'user1@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->from(route('login'))->post(route('login'), [
            'login' => 'user1@example.com',
            'password' => 'salahbanget',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'login' => 'Email/nomor telepon atau password salah, atau akun tidak aktif.',
        ]);
        $this->assertGuest();
    }

    // 5. Login berhasil sebagai pengemudi
    public function test_login_berhasil_sebagai_pengemudi(): void
    {
        $pengemudi = $this->createUser([
            'email' => 'user2@example.com',
            'role' => Role::DRIVER,
            'nama' => 'Wijaya',
        ]);

        $response = $this->post(route('login'), [
            'login' => 'user2@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('driver.home', absolute: false));
        $this->assertAuthenticatedAs($pengemudi);
    }

    // 6. Login berhasil sebagai operator
    public function test_login_berhasil_sebagai_operator(): void
    {
        $operator = $this->createUser([
            'email' => 'operator@example.com',
            'role' => Role::OPERATOR,
            'nama' => 'Hartono',
        ]);

        $response = $this->post(route('login'), [
            'login' => 'operator@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($operator);
    }

    // 7. Login berhasil sebagai admin
    public function test_login_berhasil_sebagai_admin(): void
    {
        $admin = $this->createUser([
            'email' => 'admin@example.com',
            'role' => Role::ADMIN,
            'nama' => 'Siregar',
        ]);

        $response = $this->post(route('login'), [
            'login' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));
        $this->assertAuthenticatedAs($admin);
    }
}
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    // 1. Menguji halaman registrasi dapat dibuka
    public function test_halaman_register_dapat_dibuka(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    // 2. Menguji registrasi dengan data valid
    public function test_user_berhasil_melakukan_registrasi(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Budi Santoso',
            'username' => 'budi123',
            'email' => 'budi@gmail.com',
            'nomor_telepon' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'nama' => 'Budi Santoso',
            'username' => 'budi123',
            'email' => 'budi@gmail.com',
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);
    }

    // 3. Menguji registrasi jika data wajib kosong
    public function test_registrasi_gagal_jika_data_wajib_kosong(): void
    {
        $response = $this->post('/register', []);

        $response->assertSessionHasErrors([
            'nama',
            'username',
            'email',
            'password',
        ]);
    }

    // 4. Menguji registrasi dengan username yang sudah digunakan
    public function test_registrasi_gagal_jika_username_sudah_digunakan(): void
    {
        User::create([
            'nama' => 'Budi Santoso',
            'username' => 'budi123',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->post('/register', [
            'nama' => 'Budi Baru',
            'username' => 'budi123',
            'email' => 'budi2@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['username']);
    }

    // 5. Menguji registrasi dengan email yang sudah digunakan
    public function test_registrasi_gagal_jika_email_sudah_digunakan(): void
    {
        User::create([
            'nama' => 'Budi Santoso',
            'username' => 'budi123',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->post('/register', [
            'nama' => 'Budi Baru',
            'username' => 'budi456',
            'email' => 'budi@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    // 6. Menguji konfirmasi password yang tidak cocok
    public function test_registrasi_gagal_jika_konfirmasi_password_tidak_cocok(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Budi Santoso',
            'username' => 'budi123',
            'email' => 'budi@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password456',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    // 7. Menguji password disimpan dalam bentuk hash
    public function test_password_berhasil_disimpan_dalam_bentuk_hash(): void
    {
        $this->post('/register', [
            'nama' => 'Budi Santoso',
            'username' => 'budi123',
            'email' => 'budi@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('username', 'budi123')->first();

        $this->assertNotNull($user);
        $this->assertTrue(
            Hash::check('password123', $user->password)
        );
    }
}

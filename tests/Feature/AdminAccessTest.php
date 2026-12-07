<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Membuat akun testing dengan username dan email unik.
     */
    private function createUser(array $overrides = []): User
    {
        $unique = (string) Str::uuid();

        return User::create(array_merge([
            'nama'        => 'Pengguna Testing',
            'username'    => 'testing_' . $unique,
            'email'       => 'testing_' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'user',
            'status_akun' => 'aktif',
        ], $overrides));
    }

    /**
     * 1. Admin berhasil login dan diarahkan ke dashboard admin.
     */
    public function test_admin_berhasil_login_dan_masuk_dashboard(): void
    {
        $username = 'admin_' . Str::uuid();

        $admin = $this->createUser([
            'nama'     => 'Admin Testing',
            'username' => $username,
            'email'    => $username . '@example.com',
            'role'     => 'admin',
        ]);

        $response = $this->post(route('login.process'), [
            'username' => $username,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * 2. Login admin ditolak jika password salah.
     */
    public function test_admin_gagal_login_jika_password_salah(): void
    {
        $username = 'admin_' . Str::uuid();

        $this->createUser([
            'username' => $username,
            'email'    => $username . '@example.com',
            'role'     => 'admin',
        ]);

        $response = $this->from(route('login'))
            ->post(route('login.process'), [
                'username' => $username,
                'password' => 'password_salah',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username']);

        $this->assertGuest();
    }

    /**
     * 3. User tidak boleh mengakses dashboard admin.
     */
    public function test_user_tidak_dapat_mengakses_dashboard_admin(): void
    {
        $user = $this->createUser([
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    /**
     * 4. Operator tidak boleh mengakses dashboard admin.
     */
    public function test_operator_tidak_dapat_mengakses_dashboard_admin(): void
    {
        $operator = $this->createUser([
            'role' => 'operator',
        ]);

        $response = $this->actingAs($operator)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    /**
     * 5. Pengunjung yang belum login diarahkan ke halaman login.
     */
    public function test_pengunjung_tanpa_login_diarahkan_ke_halaman_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /**
     * 6. Admin berhasil logout dan session berakhir.
     */
    public function test_admin_berhasil_logout(): void
    {
        $admin = $this->createUser([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('logout'));

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /**
     * 7. Admin tidak dapat mengakses dashboard setelah logout.
     */
    public function test_admin_tidak_dapat_mengakses_dashboard_setelah_logout(): void
    {
        $admin = $this->createUser([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('login'));

        $this->assertGuest();

        $dashboardResponse = $this->get(route('admin.dashboard'));

        $dashboardResponse->assertRedirect(route('login'));
    }
}

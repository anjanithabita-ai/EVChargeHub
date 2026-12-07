<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Location;
use App\Models\Charger;
use App\Models\ChargingSession;
use App\Models\Payment;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Membuat akun admin untuk testing.
     */
    private function createAdmin(): User
    {
        $unique = Str::lower(Str::random(6));

        return User::create([
            'nama'        => 'Admin Dashboard Testing',
            'username'    => 'adm' . $unique,
            'email'       => 'adm' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'admin',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * 1. Admin berhasil membuka dashboard.
     */
    public function test_admin_berhasil_membuka_dashboard(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewIs('admin.dashboard');
    }

    /**
     * 2. Dashboard menampilkan total pengguna.
     */
    public function test_dashboard_menampilkan_total_pengguna(): void
    {
        $admin = $this->createAdmin();
        $totalUsers = User::where('role', 'user')->count();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalUsers', $totalUsers);
        $response->assertSee('Total Pengguna');
    }

    /**
     * 3. Dashboard menampilkan total charging station.
     */
    public function test_dashboard_menampilkan_total_charging_station(): void
    {
        $admin = $this->createAdmin();
        $totalLocations = Location::count();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalLocations', $totalLocations);
        $response->assertSee('Charging Station');
    }

    /**
     * 4. Dashboard menampilkan total charger.
     */
    public function test_dashboard_menampilkan_total_charger(): void
    {
        $admin = $this->createAdmin();
        $totalChargers = Charger::count();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalChargers', $totalChargers);
        $response->assertSee('Total Charger');
    }

    /**
     * 5. Dashboard menampilkan total sesi charging.
     */
    public function test_dashboard_menampilkan_total_sesi_charging(): void
    {
        $admin = $this->createAdmin();
        $totalSessions = ChargingSession::count();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalSessions', $totalSessions);
        $response->assertSee('Total Sesi Charging');
    }

    /**
     * 6. Dashboard menampilkan total pembayaran.
     */
    public function test_dashboard_menampilkan_total_pembayaran(): void
    {
        $admin = $this->createAdmin();
        $totalPayments = Payment::count();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalPayments', $totalPayments);
        $response->assertSee('Total Pembayaran');
    }

    /**
     * 7. Dashboard menampilkan informasi sistem dan akses cepat.
     */
    public function test_dashboard_menampilkan_informasi_sistem_dan_akses_cepat(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Admin');
        $response->assertSee('Selamat Datang, Admin!');
        $response->assertSee('Akses Cepat');
        $response->assertSee('Informasi Sistem');
        $response->assertSee('EVChargeHub');
        $response->assertSee('Administrator');
    }

    /**
     * 8. User tidak dapat membuka dashboard admin.
     */
    public function test_user_tidak_dapat_membuka_dashboard_admin(): void
    {
        $unique = Str::lower(Str::random(6));

        $user = User::create([
            'nama'        => 'User Testing Dashboard',
            'username'    => 'usr' . $unique,
            'email'       => 'usr' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($user)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    /**
     * 9. Operator tidak dapat membuka dashboard admin.
     */
    public function test_operator_tidak_dapat_membuka_dashboard_admin(): void
    {
        $unique = Str::lower(Str::random(6));

        $operator = User::create([
            'nama'        => 'Operator Testing Dashboard',
            'username'    => 'opr' . $unique,
            'email'       => 'opr' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'operator',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($operator)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    /**
     * 10. Pengunjung tanpa login diarahkan ke halaman login.
     */
    public function test_pengunjung_tanpa_login_diarahkan_ke_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }
}

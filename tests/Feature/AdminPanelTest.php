<?php

namespace Tests\Feature;

use App\Models\Charger;
use App\Models\ChargingSession;
use App\Models\Location;
use App\Models\Payment;
use App\Models\StationReview;
use App\Models\Tariff;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $migrations = [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_09_11_032531_create_vehicles_table.php',
            'database/migrations/2026_09_11_032532_create_locations_table.php',
            'database/migrations/2026_09_11_032542_create_chargers_table.php',
            'database/migrations/2026_09_11_032543_create_tariffs_table.php',
            'database/migrations/2026_09_11_032544_create_charging_sessions_table.php',
            'database/migrations/2026_09_11_032545_create_payments_table.php',
            'database/migrations/2026_09_14_064044_add_username_to_users_table.php',
            'database/migrations/2026_09_29_095259_create_station_reviews_table.php',
            'database/migrations/2026_10_04_185518_add_foto_to_users_table.php',
            'database/migrations/2026_10_11_000001_create_charger_reports_table.php',
            'database/migrations/2026_11_13_000001_add_saldo_to_users_table.php',
            'database/migrations/2026_11_13_000002_create_wallet_transactions_table.php',
        ];

        foreach ($migrations as $migration) {
            Artisan::call('migrate', ['--path' => $migration]);
        }
    }

    private function createUser(string $role, string $username): User
    {
        return User::create([
            'nama' => ucfirst($role) . ' ' . $username,
            'username' => $username,
            'email' => $username . '@test.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_akun' => 'aktif',
        ]);
    }

    private function seedSampleOperationalData(User $driver): array
    {
        $location = Location::create([
            'nama_lokasi' => 'Stasiun Pusat',
            'alamat' => 'Jl. Sudirman No. 1',
            'latitude' => -7.7829,
            'longitude' => 110.3670,
            'jam_buka' => '06:00:00',
            'jam_tutup' => '23:00:00',
            'fasilitas' => 'Parkir, Toilet',
            'status' => 'aktif',
        ]);

        $charger = Charger::create([
            'id_location' => $location->id_location,
            'kode_perangkat' => 'CHG-PST-01',
            'tipe_konektor' => 'CCS2',
            'daya_kw' => 50,
            'status' => 'tersedia',
        ]);

        $tariff = Tariff::create([
            'id_location' => $location->id_location,
            'harga_per_kwh' => 2500,
            'biaya_minimum' => 5000,
            'biaya_parkir' => 2000,
            'berlaku_mulai' => now()->subDays(5),
            'status' => 'aktif',
        ]);

        $vehicle = Vehicle::create([
            'id_user' => $driver->id_user,
            'merek' => 'Wuling',
            'model' => 'Air EV',
            'nomor_polisi' => 'AB1111AA',
            'tipe_konektor' => 'CCS2',
        ]);

        $session = ChargingSession::create([
            'id_user' => $driver->id_user,
            'id_vehicle' => $vehicle->id_vehicle,
            'id_charger' => $charger->id_charger,
            'id_tariff' => $tariff->id_tariff,
            'waktu_mulai' => now()->subHours(2),
            'waktu_selesai' => now()->subHour(),
            'energi_kwh' => 12.5,
            'durasi_menit' => 60,
            'total_biaya' => 33250,
            'status' => 'selesai',
        ]);

        $payment = Payment::create([
            'id_session' => $session->id_session,
            'metode' => 'qr',
            'jumlah' => 33250,
            'status' => 'berhasil',
            'waktu_pembayaran' => now()->subMinutes(50),
            'referensi_gateway' => 'QRIS-TEST-01',
        ]);

        $review = StationReview::create([
            'id_location' => $location->id_location,
            'id_user' => $driver->id_user,
            'rating' => 5,
            'ulasan' => 'Pengisian cepat dan nyaman',
        ]);

        return compact('location', 'charger', 'tariff', 'session', 'payment', 'review');
    }

    public function test_admin_can_access_all_grouped_sidebar_pages(): void
    {
        $admin = $this->createUser('admin', 'adminutama');
        $driver = $this->createUser('user', 'driveruji');
        $this->createUser('operator', 'operatoruji');
        $this->seedSampleOperationalData($driver);

        $routes = [
            route('admin.dashboard'),
            route('admin.stations.index'),
            route('admin.chargers.index'),
            route('admin.charger-status.index'),
            route('admin.station-status.index'),
            route('admin.tariffs.index'),
            route('admin.monitoring.index'),
            route('admin.reports.index', ['tab' => 'pendapatan']),
            route('admin.reports.index', ['tab' => 'penggunaan']),
            route('admin.reports.index', ['tab' => 'gangguan']),
            route('admin.users.index'),
            route('admin.operators.index'),
            route('admin.roles.index'),
            route('admin.audit-logs.index'),
            route('admin.payments.index'),
            route('admin.payments.refunds'),
            route('admin.reviews.index'),
        ];

        foreach ($routes as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertOk();
            $response->assertSee('Charging Station');
            $response->assertSee('User &amp; Operator', false);
            $response->assertSee('Kelola Refund Pembayaran');
            $response->assertSee('Kelola Rating &amp; Ulasan', false);
        }
    }

    public function test_admin_management_actions_work_properly(): void
    {
        $admin = $this->createUser('admin', 'adminaksi');
        $driver = $this->createUser('user', 'driveraksi');
        $data = $this->seedSampleOperationalData($driver);

        // Update charger status
        $this->actingAs($admin)
            ->patch(route('admin.chargers.status', $data['charger']->id_charger), ['status' => 'offline'])
            ->assertRedirect(route('admin.charger-status.index'));
        $this->assertDatabaseHas('chargers', [
            'id_charger' => $data['charger']->id_charger,
            'status' => 'offline',
        ]);

        // Update station status
        $this->actingAs($admin)
            ->patch(route('admin.stations.status', $data['location']->id_location), ['status' => 'maintenance'])
            ->assertRedirect(route('admin.station-status.index'));
        $this->assertDatabaseHas('locations', [
            'id_location' => $data['location']->id_location,
            'status' => 'maintenance',
        ]);

        // Toggle user status
        $this->actingAs($admin)
            ->patch(route('admin.users.status', $driver->id_user), ['status_akun' => 'nonaktif'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id_user' => $driver->id_user,
            'status_akun' => 'nonaktif',
        ]);

        // Create operator
        $this->actingAs($admin)
            ->post(route('admin.operators.store'), [
                'nama' => 'Operator Baru',
                'username' => 'opbaru',
                'email' => 'opbaru@test.com',
                'nomor_telepon' => '08123456789',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.operators.index'));
        $this->assertDatabaseHas('users', [
            'username' => 'opbaru',
            'role' => 'operator',
        ]);

        // Update role of another user (not self)
        $this->actingAs($admin)
            ->patch(route('admin.roles.update', $driver->id_user), ['role' => 'operator'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id_user' => $driver->id_user,
            'role' => 'operator',
        ]);

        // Cannot change own role
        $this->actingAs($admin)
            ->patch(route('admin.roles.update', $admin->id_user), ['role' => 'user'])
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id_user' => $admin->id_user,
            'role' => 'admin',
        ]);

        // Delete review
        $this->actingAs($admin)
            ->delete(route('admin.reviews.destroy', $data['review']->id_review))
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseMissing('station_reviews', [
            'id_review' => $data['review']->id_review,
        ]);
    }

    public function test_non_admin_cannot_access_new_admin_routes(): void
    {
        $operator = $this->createUser('operator', 'opblocked');

        $this->actingAs($operator)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.operators.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.roles.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.audit-logs.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.reviews.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.charger-status.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.station-status.index'))->assertStatus(403);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Location;
use App\Models\Charger;
use App\Models\Vehicle;
use App\Models\Tariff;
use App\Models\ChargingSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ChargingTest extends TestCase
{
    use RefreshDatabase;

    // Membuat pengguna untuk pengujian
    private function createUser(
        string $username = 'chargingtest',
        float $saldo = 150000
    ): User {
        return User::create([
            'nama' => 'Pengguna Test',
            'username' => $username,
            'email' => $username . '@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
            'saldo' => $saldo,
        ]);
    }

    // Membuat lokasi stasiun
    private function createStation(): Location
    {
        return Location::create([
            'nama_lokasi' => 'Stasiun EV Yogyakarta',
            'alamat' => 'Jalan Malioboro Yogyakarta',
            'latitude' => -7.7956,
            'longitude' => 110.3695,
            'jam_buka' => '08:00:00',
            'jam_tutup' => '22:00:00',
            'fasilitas' => 'Parkir dan toilet',
            'status' => 'aktif',
        ]);
    }

    // Membuat charger
    private function createCharger(
        Location $station,
        array $data = []
    ): Charger {
        static $number = 0;
        $number++;

        return Charger::create(array_merge([
            'id_location' => $station->id_location,
            'kode_perangkat' => 'CHARGING-' . $number,
            'tipe_konektor' => 'CCS2',
            'daya_kw' => 50,
            'status' => 'tersedia',
        ], $data));
    }

    // Membuat kendaraan
    private function createVehicle(
        User $user,
        array $data = []
    ): Vehicle {
        static $number = 0;
        $number++;

        return Vehicle::create(array_merge([
            'id_user' => $user->id_user,
            'merek' => 'Hyundai',
            'model' => 'IONIQ 5',
            'nomor_polisi' => 'AB' . str_pad($number, 4, '0', STR_PAD_LEFT) . 'CD',
            'tipe_konektor' => 'CCS2',
        ], $data));
    }

    // Membuat tarif charging
    private function createTariff(Location $station): Tariff
    {
        $id = DB::table('tariffs')->insertGetId([
            'id_location' => $station->id_location,
            'harga_per_kwh' => 2500,
            'biaya_minimum' => 10000,
            'biaya_parkir' => 0,
            'berlaku_mulai' => now()->subDay(),
            'berlaku_selesai' => null,
            'status' => 'aktif',
        ]);

        return Tariff::findOrFail($id);
    }

    // Membuat sesi charging
    private function createSession(
        User $user,
        Vehicle $vehicle,
        Charger $charger,
        Tariff $tariff,
        array $data = []
    ): ChargingSession {
        return ChargingSession::create(array_merge([
            'id_user' => $user->id_user,
            'id_vehicle' => $vehicle->id_vehicle,
            'id_charger' => $charger->id_charger,
            'id_tariff' => $tariff->id_tariff,
            'waktu_mulai' => now()->subMinutes(10),
            'waktu_selesai' => null,
            'energi_kwh' => 0,
            'durasi_menit' => 0,
            'total_biaya' => 0,
            'status' => 'berlangsung',
        ], $data));
    }

    // 1. Pengguna dapat membuka halaman pilih charger
    public function test_user_can_view_charging_create_page(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();
        $charger = $this->createCharger($station);

        $this->createVehicle($user);

        $response = $this->actingAs($user)
            ->get(route('charging.create', $charger->id_charger));

        $response->assertStatus(200);
        $response->assertViewIs('user.charging.create');
        $response->assertViewHas('charger');
        $response->assertViewHas('vehicles');
    }

    // 2. Saldo kurang dari Rp100.000 tidak dapat memulai charging
    public function test_user_with_insufficient_balance_cannot_open_charging_page(): void
    {
        $user = $this->createUser('saldo_kurang', 50000);
        $station = $this->createStation();
        $charger = $this->createCharger($station);

        $response = $this->actingAs($user)
            ->get(route('charging.create', $charger->id_charger));

        $response->assertRedirect(route('user.wallet'));
        $response->assertSessionHas('error');
    }

    // 3. Charger yang tidak tersedia tidak dapat dipilih
    public function test_user_cannot_select_unavailable_charger(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();

        $charger = $this->createCharger($station, [
            'status' => 'offline',
        ]);

        $response = $this->actingAs($user)
            ->from(route('stations.index'))
            ->get(route('charging.create', $charger->id_charger));

        $response->assertRedirect(route('stations.index'));
        $response->assertSessionHas('error');
    }

    // 4. Pengguna tanpa kendaraan diarahkan menambahkan kendaraan
    public function test_user_without_vehicle_is_redirected_to_vehicle_create(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();
        $charger = $this->createCharger($station);

        $response = $this->actingAs($user)
            ->get(route('charging.create', $charger->id_charger));

        $response->assertRedirect(route('vehicles.create'));
        $response->assertSessionHas('error');
    }

    // 5. Konektor kendaraan yang tidak sesuai ditolak
    public function test_user_cannot_start_charging_with_incompatible_connector(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();

        $charger = $this->createCharger($station, [
            'tipe_konektor' => 'CCS2',
        ]);

        $vehicle = $this->createVehicle($user, [
            'tipe_konektor' => 'CHAdeMO',
        ]);

        $this->createTariff($station);

        $response = $this->actingAs($user)
            ->from(route('charging.create', $charger->id_charger))
            ->post(route('charging.start', $charger->id_charger), [
                'id_vehicle' => $vehicle->id_vehicle,
            ]);

        $response->assertRedirect(
            route('charging.create', $charger->id_charger)
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseCount('charging_sessions', 0);
    }

    // 6. Pengguna tidak dapat menggunakan kendaraan milik pengguna lain
    public function test_user_cannot_start_charging_with_another_users_vehicle(): void
    {
        $user = $this->createUser();
        $anotherUser = $this->createUser('penggunalain');

        $station = $this->createStation();
        $charger = $this->createCharger($station);

        $vehicle = $this->createVehicle($anotherUser);

        $this->createTariff($station);

        $response = $this->actingAs($user)
            ->from(route('charging.create', $charger->id_charger))
            ->post(route('charging.start', $charger->id_charger), [
                'id_vehicle' => $vehicle->id_vehicle,
            ]);

        $response->assertRedirect(
            route('charging.create', $charger->id_charger)
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseCount('charging_sessions', 0);
    }

    // 7. Pengguna berhasil memulai charging
    public function test_user_can_start_charging_successfully(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();
        $charger = $this->createCharger($station);
        $vehicle = $this->createVehicle($user);

        $this->createTariff($station);

        $response = $this->actingAs($user)
            ->post(route('charging.start', $charger->id_charger), [
                'id_vehicle' => $vehicle->id_vehicle,
            ]);

        $session = ChargingSession::first();

        $this->assertNotNull($session);

        $response->assertRedirect(
            route('charging.monitor', $session->id_session)
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('charging_sessions', [
            'id_session' => $session->id_session,
            'id_user' => $user->id_user,
            'id_vehicle' => $vehicle->id_vehicle,
            'status' => 'berlangsung',
        ]);

        $this->assertDatabaseHas('chargers', [
            'id_charger' => $charger->id_charger,
            'status' => 'digunakan',
        ]);
    }

    // 8. Pengguna dapat melihat monitoring sesi miliknya
    public function test_user_can_view_own_charging_monitor(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();
        $charger = $this->createCharger($station);
        $vehicle = $this->createVehicle($user);
        $tariff = $this->createTariff($station);

        $session = $this->createSession(
            $user,
            $vehicle,
            $charger,
            $tariff
        );

        $response = $this->actingAs($user)
            ->get(route('charging.monitor', $session->id_session));

        $response->assertStatus(200);
        $response->assertViewIs('user.charging.monitor');
        $response->assertViewHas('session');
    }

    // 9. Pengguna lain tidak dapat melihat sesi charging
    public function test_user_cannot_view_another_users_charging_monitor(): void
    {
        $user = $this->createUser();
        $anotherUser = $this->createUser('penggunalain');

        $station = $this->createStation();
        $charger = $this->createCharger($station);
        $vehicle = $this->createVehicle($anotherUser);
        $tariff = $this->createTariff($station);

        $session = $this->createSession(
            $anotherUser,
            $vehicle,
            $charger,
            $tariff
        );

        $response = $this->actingAs($user)
            ->get(route('charging.monitor', $session->id_session));

        $response->assertForbidden();
    }

    // 10. Pengguna berhasil membatalkan sesi charging
    public function test_user_can_cancel_own_charging_session(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();
        $charger = $this->createCharger($station, [
            'status' => 'digunakan',
        ]);

        $vehicle = $this->createVehicle($user);
        $tariff = $this->createTariff($station);

        $session = $this->createSession(
            $user,
            $vehicle,
            $charger,
            $tariff
        );

        $response = $this->actingAs($user)
            ->post(route('charging.cancel', $session->id_session));

        $response->assertRedirect(
            route('charging.monitor', $session->id_session)
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('charging_sessions', [
            'id_session' => $session->id_session,
            'status' => 'dibatalkan',
            'energi_kwh' => 0,
            'total_biaya' => 0,
        ]);

        $this->assertDatabaseHas('chargers', [
            'id_charger' => $charger->id_charger,
            'status' => 'tersedia',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id_user,
            'type' => 'charging',
            'title' => 'Charging Dibatalkan',
        ]);
    }

    // 11. Pengguna berhasil menghentikan charging
    public function test_user_can_stop_charging_successfully(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();

        $charger = $this->createCharger($station, [
            'status' => 'digunakan',
            'daya_kw' => 50,
        ]);

        $vehicle = $this->createVehicle($user);
        $tariff = $this->createTariff($station);

        $session = $this->createSession(
            $user,
            $vehicle,
            $charger,
            $tariff,
            [
                'waktu_mulai' => now()->subMinutes(10),
            ]
        );

        $response = $this->actingAs($user)
            ->post(route('charging.stop', $session->id_session));

        $response->assertRedirect(
            route('charging.monitor', $session->id_session)
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('charging_sessions', [
            'id_session' => $session->id_session,
            'status' => 'selesai',
        ]);

        $this->assertDatabaseHas('chargers', [
            'id_charger' => $charger->id_charger,
            'status' => 'tersedia',
        ]);

        $updatedSession = ChargingSession::findOrFail(
            $session->id_session
        );

        $this->assertNotNull($updatedSession->waktu_selesai);
        $this->assertGreaterThanOrEqual(1, $updatedSession->durasi_menit);
        $this->assertGreaterThanOrEqual(10000, (float) $updatedSession->total_biaya);
    }

    // 12. Pengguna dapat melihat riwayat charging
    public function test_user_can_view_own_charging_history(): void
    {
        $user = $this->createUser();
        $station = $this->createStation();
        $charger = $this->createCharger($station);
        $vehicle = $this->createVehicle($user);
        $tariff = $this->createTariff($station);

        $this->createSession(
            $user,
            $vehicle,
            $charger,
            $tariff
        );

        $response = $this->actingAs($user)
            ->get(route('charging.history'));

        $response->assertStatus(200);
        $response->assertViewIs('user.charging.history');
        $response->assertViewHas('sessions');
        $response->assertViewHas('reviewableSessionIds');
    }

    // 13. Guest tidak dapat membuka halaman charging
    public function test_guest_cannot_access_charging_page(): void
    {
        $station = $this->createStation();
        $charger = $this->createCharger($station);

        $response = $this->get(
            route('charging.create', $charger->id_charger)
        );

        $response->assertRedirect(route('login'));
    }
}

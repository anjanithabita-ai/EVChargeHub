<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Location;
use App\Models\Charger;
use App\Models\Vehicle;
use App\Models\ChargingSession;
use App\Models\Payment;
use App\Models\StationReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StationTest extends TestCase
{
    use RefreshDatabase;

    // Membuat akun pengguna untuk pengujian
    private function createUser(string $username = 'penggunatest'): User
    {
        return User::create([
            'nama' => 'Pengguna Test',
            'username' => $username,
            'email' => $username . '@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);
    }

    // Membuat data stasiun untuk pengujian
    private function createStation(array $data = []): Location
    {
        return Location::create(array_merge([
            'nama_lokasi' => 'Stasiun EV Yogyakarta',
            'alamat' => 'Jalan Malioboro Yogyakarta',
            'latitude' => -7.7956,
            'longitude' => 110.3695,
            'jam_buka' => '08:00:00',
            'jam_tutup' => '22:00:00',
            'fasilitas' => 'Parkir dan toilet',
            'status' => 'aktif',
        ], $data));
    }

    // Membuat data charger untuk pengujian
    private function createCharger(
        Location $location,
        array $data = []
    ): Charger {
        static $number = 0;
        $number++;

        return Charger::create(array_merge([
            'id_location' => $location->id_location,
            'kode_perangkat' => 'CHARGER-' . $number,
            'tipe_konektor' => 'CCS2',
            'daya_kw' => 50.00,
            'status' => 'tersedia',
        ], $data));
    }

    // Membuat sesi charging yang memenuhi syarat untuk review
    private function createCompletedSession(User $user, Charger $charger): ChargingSession
    {
        $vehicle = Vehicle::create([
            'id_user' => $user->id_user,
            'merek' => 'Hyundai',
            'model' => 'IONIQ 5',
            'nomor_polisi' => 'AB1234CD',
            'tipe_konektor' => 'CCS2',
        ]);

        $tariffId = DB::table('tariffs')->insertGetId([
            'id_location' => $charger->id_location,
            'harga_per_kwh' => 2500,
            'biaya_minimum' => 0,
            'biaya_parkir' => 0,
            'berlaku_mulai' => now()->subDay(),
            'berlaku_selesai' => null,
            'status' => 'aktif',
        ]);

        $session = ChargingSession::create([
            'id_user' => $user->id_user,
            'id_vehicle' => $vehicle->id_vehicle,
            'id_charger' => $charger->id_charger,
            'id_tariff' => $tariffId,
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now(),
            'energi_kwh' => 20,
            'durasi_menit' => 60,
            'total_biaya' => 50000,
            'status' => 'selesai',
        ]);

        Payment::create([
            'id_session' => $session->id_session,
            'metode' => 'ewallet',
            'jumlah' => 50000,
            'status' => 'berhasil',
            'waktu_pembayaran' => now(),
            'referensi_gateway' => 'TEST-PAYMENT-001',
        ]);

        return $session;
    }

    // 1. Pengguna dapat melihat daftar stasiun
    public function test_user_can_view_station_list(): void
    {
        $user = $this->createUser();

        $this->createStation();

        $response = $this->actingAs($user)
            ->get(route('stations.index'));

        $response->assertStatus(200);
        $response->assertViewIs('user.stations.index');
        $response->assertViewHas('locations');
    }

    // 2. Guest tidak dapat melihat daftar stasiun
    public function test_guest_cannot_view_station_list(): void
    {
        $response = $this->get(route('stations.index'));

        $response->assertRedirect(route('login'));
    }

    // 3. Pengguna dapat mencari stasiun berdasarkan nama
    public function test_user_can_search_station_by_name(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $this->createStation([
            'nama_lokasi' => 'Stasiun EV Semarang',
            'alamat' => 'Jalan Pemuda Semarang',
        ]);

        $response = $this->actingAs($user)
            ->get(route('stations.index', [
                'search' => 'Yogyakarta',
            ]));

        $response->assertStatus(200);

        $response->assertViewHas('locations', function ($locations) use ($station) {
            return $locations->contains(
                'id_location',
                $station->id_location
            ) && $locations->count() === 1;
        });
    }

    // 4. Pengguna dapat mencari stasiun berdasarkan alamat
    public function test_user_can_search_station_by_address(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $this->createStation([
            'nama_lokasi' => 'Stasiun EV Semarang',
            'alamat' => 'Jalan Pemuda Semarang',
        ]);

        $response = $this->actingAs($user)
            ->get(route('stations.index', [
                'search' => 'Malioboro',
            ]));

        $response->assertStatus(200);

        $response->assertViewHas('locations', function ($locations) use ($station) {
            return $locations->contains(
                'id_location',
                $station->id_location
            ) && $locations->count() === 1;
        });
    }

    // 5. Pengguna dapat memfilter stasiun berdasarkan status
    public function test_user_can_filter_station_by_status(): void
    {
        $user = $this->createUser();

        $activeStation = $this->createStation();

        $this->createStation([
            'nama_lokasi' => 'Stasiun Maintenance',
            'status' => 'maintenance',
        ]);

        $response = $this->actingAs($user)
            ->get(route('stations.index', [
                'status' => 'aktif',
            ]));

        $response->assertStatus(200);

        $response->assertViewHas('locations', function ($locations) use ($activeStation) {
            return $locations->contains(
                'id_location',
                $activeStation->id_location
            ) && $locations->count() === 1;
        });
    }

    // 6. Pengguna dapat memfilter stasiun berdasarkan tipe konektor
    public function test_user_can_filter_station_by_connector_type(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $this->createCharger($station, [
            'tipe_konektor' => 'CCS2',
        ]);

        $anotherStation = $this->createStation([
            'nama_lokasi' => 'Stasiun EV Semarang',
        ]);

        $this->createCharger($anotherStation, [
            'kode_perangkat' => 'CHARGER-SEM-01',
            'tipe_konektor' => 'CHAdeMO',
        ]);

        $response = $this->actingAs($user)
            ->get(route('stations.index', [
                'tipe_konektor' => 'CCS2',
            ]));

        $response->assertStatus(200);

        $response->assertViewHas('locations', function ($locations) use ($station) {
            return $locations->contains(
                'id_location',
                $station->id_location
            ) && $locations->count() === 1;
        });
    }

    // 7. Pengguna dapat melihat detail stasiun
    public function test_user_can_view_station_detail(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $response = $this->actingAs($user)
            ->get(route('stations.show', $station->id_location));

        $response->assertStatus(200);
        $response->assertViewIs('user.stations.show');
        $response->assertViewHas('location');
    }

    // 8. Pengguna tidak dapat melihat detail stasiun yang tidak tersedia
    public function test_user_cannot_view_nonexistent_station(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->get(route('stations.show', 99999));

        $response->assertNotFound();
    }

    // 9. Sistem menghitung jumlah charger berdasarkan status
    public function test_station_detail_displays_charger_status_counts(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $this->createCharger($station, [
            'status' => 'tersedia',
        ]);

        $this->createCharger($station, [
            'status' => 'tersedia',
        ]);

        $this->createCharger($station, [
            'status' => 'digunakan',
        ]);

        $this->createCharger($station, [
            'status' => 'offline',
        ]);

        $this->createCharger($station, [
            'status' => 'rusak',
        ]);

        $response = $this->actingAs($user)
            ->get(route('stations.show', $station->id_location));

        $response->assertStatus(200);

        $response->assertViewHas('totalCharger', 5);
        $response->assertViewHas('chargerTersedia', 2);
        $response->assertViewHas('chargerDigunakan', 1);
        $response->assertViewHas('chargerOffline', 1);
        $response->assertViewHas('chargerRusak', 1);
    }

    // 10. Pengguna belum berhak memberikan ulasan jika belum menyelesaikan charging
    public function test_user_cannot_review_station_without_completed_charging(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $response = $this->actingAs($user)
            ->post(route('station.reviews.store', $station->id_location), [
                'rating' => 5,
                'ulasan' => 'Stasiun sangat bagus.',
            ]);

        $response->assertSessionHasErrors('rating');

        $this->assertDatabaseMissing('station_reviews', [
            'id_location' => $station->id_location,
            'id_user' => $user->id_user,
        ]);
    }

    // 11. Pengguna dapat memberikan ulasan setelah charging selesai dan pembayaran berhasil
    public function test_user_can_review_station_after_successful_charging(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $charger = $this->createCharger($station);

        $this->createCompletedSession($user, $charger);

        $response = $this->actingAs($user)
            ->post(route('station.reviews.store', $station->id_location), [
                'rating' => 5,
                'ulasan' => 'Stasiun sangat bagus.',
            ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('station_reviews', [
            'id_location' => $station->id_location,
            'id_user' => $user->id_user,
            'rating' => 5,
            'ulasan' => 'Stasiun sangat bagus.',
        ]);
    }

    // 12. Pengguna tidak dapat memberikan ulasan dua kali pada stasiun yang sama
    public function test_user_cannot_review_station_twice(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $charger = $this->createCharger($station);

        $this->createCompletedSession($user, $charger);

        StationReview::create([
            'id_location' => $station->id_location,
            'id_user' => $user->id_user,
            'rating' => 4,
            'ulasan' => 'Sudah pernah memberikan ulasan.',
        ]);

        $response = $this->actingAs($user)
            ->post(route('station.reviews.store', $station->id_location), [
                'rating' => 5,
                'ulasan' => 'Mencoba memberikan ulasan lagi.',
            ]);

        $response->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('station_reviews', 1);
    }

    // 13. Rating harus berada pada rentang 1 sampai 5
    public function test_station_review_rating_must_be_between_one_and_five(): void
    {
        $user = $this->createUser();

        $station = $this->createStation();

        $charger = $this->createCharger($station);

        $this->createCompletedSession($user, $charger);

        $response = $this->actingAs($user)
            ->post(route('station.reviews.store', $station->id_location), [
                'rating' => 6,
                'ulasan' => 'Rating tidak valid.',
            ]);

        $response->assertSessionHasErrors('rating');

        $this->assertDatabaseMissing('station_reviews', [
            'id_location' => $station->id_location,
            'id_user' => $user->id_user,
        ]);
    }

    // 14. Guest tidak dapat memberikan ulasan
    public function test_guest_cannot_review_station(): void
    {
        $station = $this->createStation();

        $response = $this->post(
            route('station.reviews.store', $station->id_location),
            [
                'rating' => 5,
                'ulasan' => 'Stasiun bagus.',
            ]
        );

        $response->assertRedirect(route('login'));

        $this->assertDatabaseCount('station_reviews', 0);
    }
}

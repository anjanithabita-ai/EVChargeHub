<?php

namespace Tests\Feature;

use App\Models\Charger;
use App\Models\ChargingSession;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OperatorReportFilterTest extends TestCase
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
            'database/migrations/2026_10_04_185518_add_foto_to_users_table.php',
            'database/migrations/2026_11_13_000001_add_saldo_to_users_table.php',
        ];

        foreach ($migrations as $migration) {
            Artisan::call('migrate', ['--path' => $migration]);
        }
    }

    private function createOperator(): User
    {
        return User::create([
            'nama' => 'Operator Test',
            'username' => 'operatortest',
            'email' => 'operator@test.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
            'status_akun' => 'aktif',
        ]);
    }

    private function createDriver(string $nama, string $username): User
    {
        return User::create([
            'nama' => $nama,
            'username' => $username,
            'email' => $username . '@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);
    }

    private function createLocation(string $namaLokasi): Location
    {
        return Location::create([
            'nama_lokasi' => $namaLokasi,
            'alamat' => 'Jl. ' . $namaLokasi,
            'latitude' => -7.7956,
            'longitude' => 110.3695,
            'jam_buka' => '08:00:00',
            'jam_tutup' => '22:00:00',
            'fasilitas' => 'Parkir',
            'status' => 'aktif',
        ]);
    }

    private function createChargerWithTariff(Location $location, string $kodePerangkat): array
    {
        $charger = Charger::create([
            'id_location' => $location->id_location,
            'kode_perangkat' => $kodePerangkat,
            'tipe_konektor' => 'CCS2',
            'daya_kw' => 50.00,
            'status' => 'tersedia',
        ]);

        $tariffId = DB::table('tariffs')->insertGetId([
            'id_location' => $location->id_location,
            'harga_per_kwh' => 2500,
            'biaya_minimum' => 0,
            'biaya_parkir' => 0,
            'berlaku_mulai' => now()->subMonth(),
            'berlaku_selesai' => null,
            'status' => 'aktif',
        ]);

        return [$charger, $tariffId];
    }

    private function createSession(
        User $driver,
        Charger $charger,
        int $tariffId,
        string $waktuMulai,
        string $status = 'selesai'
    ): ChargingSession {
        $vehicle = Vehicle::create([
            'id_user' => $driver->id_user,
            'merek' => 'Hyundai',
            'model' => 'IONIQ 5',
            'nomor_polisi' => 'AB' . rand(1000, 9999) . 'CD',
            'tipe_konektor' => 'CCS2',
        ]);

        return ChargingSession::create([
            'id_user' => $driver->id_user,
            'id_vehicle' => $vehicle->id_vehicle,
            'id_charger' => $charger->id_charger,
            'id_tariff' => $tariffId,
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $status === 'berlangsung' ? null : date('Y-m-d H:i:s', strtotime($waktuMulai . ' +1 hour')),
            'energi_kwh' => 15.5,
            'durasi_menit' => 60,
            'total_biaya' => 38750,
            'status' => $status,
        ]);
    }

    public function test_operator_can_sort_session_details_from_oldest_to_newest_and_newest_to_oldest(): void
    {
        $operator = $this->createOperator();
        $driver = $this->createDriver('Budi Santoso', 'budi');
        $location = $this->createLocation('Stasiun Malioboro');
        [$charger, $tariffId] = $this->createChargerWithTariff($location, 'CHG-001');

        $oldest = $this->createSession($driver, $charger, $tariffId, '2026-10-01 08:00:00');
        $middle = $this->createSession($driver, $charger, $tariffId, '2026-10-15 10:00:00');
        $newest = $this->createSession($driver, $charger, $tariffId, '2026-10-28 14:00:00');

        // Default: terbaru ke terlama (desc)
        $descResponse = $this->actingAs($operator)->get(route('operator.report'));
        $descResponse->assertOk();
        $descIds = $descResponse->viewData('sessionDetails')->pluck('id_session')->all();
        $this->assertSame([$newest->id_session, $middle->id_session, $oldest->id_session], $descIds);

        // Terlama ke terbaru (asc)
        $ascResponse = $this->actingAs($operator)->get(route('operator.report', [
            'detail_sort' => 'asc',
        ]));
        $ascResponse->assertOk();
        $ascIds = $ascResponse->viewData('sessionDetails')->pluck('id_session')->all();
        $this->assertSame([$oldest->id_session, $middle->id_session, $newest->id_session], $ascIds);
    }

    public function test_operator_can_filter_session_details_by_date_range_charger_location_status_and_search(): void
    {
        $operator = $this->createOperator();
        $driverBudi = $this->createDriver('Budi Santoso', 'budi1');
        $driverSiti = $this->createDriver('Siti Aminah', 'siti1');

        $locYogya = $this->createLocation('Stasiun Yogyakarta');
        $locSleman = $this->createLocation('Stasiun Sleman');

        [$chgA, $tariffYogya] = $this->createChargerWithTariff($locYogya, 'CHG-YOG-01');
        [$chgB, $tariffSleman] = $this->createChargerWithTariff($locSleman, 'CHG-SLM-02');

        $s1 = $this->createSession($driverBudi, $chgA, $tariffYogya, '2026-11-01 09:00:00', 'selesai');
        $s2 = $this->createSession($driverSiti, $chgA, $tariffYogya, '2026-11-10 11:00:00', 'dibatalkan');
        $s3 = $this->createSession($driverBudi, $chgB, $tariffSleman, '2026-11-20 15:00:00', 'selesai');

        // Filter rentang tanggal
        $dateFiltered = $this->actingAs($operator)->get(route('operator.report', [
            'detail_from' => '2026-11-05',
            'detail_to' => '2026-11-15',
        ]));
        $dateFiltered->assertOk();
        $this->assertSame([$s2->id_session], $dateFiltered->viewData('sessionDetails')->pluck('id_session')->all());
        // Ringkasan global tetap menghitung seluruh sesi
        $this->assertSame(3, $dateFiltered->viewData('totalSesi'));

        // Filter lokasi
        $locationFiltered = $this->actingAs($operator)->get(route('operator.report', [
            'detail_location' => $locSleman->id_location,
        ]));
        $locationFiltered->assertOk();
        $this->assertSame([$s3->id_session], $locationFiltered->viewData('sessionDetails')->pluck('id_session')->all());

        // Filter charger
        $chargerFiltered = $this->actingAs($operator)->get(route('operator.report', [
            'detail_charger' => $chgA->id_charger,
            'detail_sort' => 'asc',
        ]));
        $chargerFiltered->assertOk();
        $this->assertSame([$s1->id_session, $s2->id_session], $chargerFiltered->viewData('sessionDetails')->pluck('id_session')->all());

        // Filter status
        $statusFiltered = $this->actingAs($operator)->get(route('operator.report', [
            'detail_status' => 'dibatalkan',
        ]));
        $statusFiltered->assertOk();
        $this->assertSame([$s2->id_session], $statusFiltered->viewData('sessionDetails')->pluck('id_session')->all());

        // Filter pencarian nama pengemudi
        $searchFiltered = $this->actingAs($operator)->get(route('operator.report', [
            'detail_search' => 'Siti',
        ]));
        $searchFiltered->assertOk();
        $this->assertSame([$s2->id_session], $searchFiltered->viewData('sessionDetails')->pluck('id_session')->all());
    }
}

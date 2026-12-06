<?php

namespace Tests\Feature;

use App\Models\Charger;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OperatorChargerManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $migrations = [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_09_11_032532_create_locations_table.php',
            'database/migrations/2026_09_11_032542_create_chargers_table.php',
            'database/migrations/2026_09_14_064044_add_username_to_users_table.php',
            'database/migrations/2026_10_04_185518_add_foto_to_users_table.php',
            'database/migrations/2026_11_13_000001_add_saldo_to_users_table.php',
        ];

        foreach ($migrations as $migration) {
            Artisan::call('migrate', ['--path' => $migration]);
        }
    }

    private function createUser(string $role, string $username): User
    {
        return User::create([
            'nama' => ucfirst($role) . ' Test',
            'username' => $username,
            'email' => $username . '@test.com',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status_akun' => 'aktif',
        ]);
    }

    private function createLocation(string $namaLokasi = 'Stasiun Malioboro'): Location
    {
        return Location::create([
            'nama_lokasi' => $namaLokasi,
            'alamat' => 'Jl. Malioboro',
            'latitude' => -7.7956,
            'longitude' => 110.3695,
            'jam_buka' => '08:00:00',
            'jam_tutup' => '22:00:00',
            'fasilitas' => 'Parkir',
            'status' => 'aktif',
        ]);
    }

    public function test_operator_can_view_data_charger_and_create_form(): void
    {
        $operator = $this->createUser('operator', 'opcharger');
        $location = $this->createLocation();

        $listResponse = $this->actingAs($operator)->get(route('operator.chargers'));
        $listResponse->assertOk();
        $listResponse->assertSee('Tambah Charger');
        $listResponse->assertSee(route('operator.chargers.create'));

        $formResponse = $this->actingAs($operator)->get(route('operator.chargers.create'));
        $formResponse->assertOk();
        $formResponse->assertSee('Form Tambah Charger');
        $formResponse->assertSee($location->nama_lokasi);
    }

    public function test_operator_can_store_new_charger(): void
    {
        $operator = $this->createUser('operator', 'opstore');
        $location = $this->createLocation('Stasiun UGM');

        $response = $this->actingAs($operator)->post(route('operator.chargers.store'), [
            'id_location' => $location->id_location,
            'kode_perangkat' => '  CHG-UGM-01  ',
            'tipe_konektor' => 'CCS2',
            'daya_kw' => '60.5',
            'status' => 'tersedia',
        ]);

        $response->assertRedirect(route('operator.chargers'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('chargers', [
            'id_location' => $location->id_location,
            'kode_perangkat' => 'CHG-UGM-01',
            'tipe_konektor' => 'CCS2',
            'daya_kw' => 60.5,
            'status' => 'tersedia',
        ]);
    }

    public function test_store_charger_validates_unique_code_and_allowed_values(): void
    {
        $operator = $this->createUser('operator', 'opval');
        $location = $this->createLocation();

        Charger::create([
            'id_location' => $location->id_location,
            'kode_perangkat' => 'CHG-DUP-01',
            'tipe_konektor' => 'CCS2',
            'daya_kw' => 50,
            'status' => 'tersedia',
        ]);

        $response = $this->actingAs($operator)->post(route('operator.chargers.store'), [
            'id_location' => 999999,
            'kode_perangkat' => 'CHG-DUP-01',
            'tipe_konektor' => 'InvalidType',
            'daya_kw' => 0,
            'status' => 'digunakan',
        ]);

        $response->assertSessionHasErrors([
            'id_location',
            'kode_perangkat',
            'tipe_konektor',
            'daya_kw',
            'status',
        ]);
    }

    public function test_non_operator_cannot_access_create_or_store_charger(): void
    {
        $driver = $this->createUser('user', 'driver1');
        $location = $this->createLocation();

        $this->actingAs($driver)
            ->get(route('operator.chargers.create'))
            ->assertStatus(403);

        $this->actingAs($driver)
            ->post(route('operator.chargers.store'), [
                'id_location' => $location->id_location,
                'kode_perangkat' => 'CHG-BLOCK-01',
                'tipe_konektor' => 'CCS2',
                'daya_kw' => 50,
                'status' => 'tersedia',
            ])
            ->assertStatus(403);
    }
}

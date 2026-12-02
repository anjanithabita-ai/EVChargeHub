<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VehicleTest extends TestCase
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

    // Membuat data kendaraan untuk pengujian
    private function createVehicle(User $user): Vehicle
    {
        return Vehicle::create([
            'id_user' => $user->id_user,
            'merek' => 'Hyundai',
            'model' => 'IONIQ 5',
            'nomor_polisi' => 'AB1234CD',
            'tipe_konektor' => 'CCS2',
        ]);
    }

    // 1. Pengguna dapat melihat daftar kendaraan
    public function test_user_can_view_vehicle_list(): void
    {
        $user = $this->createUser();

        $this->createVehicle($user);

        $response = $this->actingAs($user)
            ->get(route('vehicles.index'));

        $response->assertStatus(200);
        $response->assertViewIs('user.vehicles.index');
        $response->assertViewHas('vehicles');
    }

    // 2. Guest tidak dapat melihat daftar kendaraan
    public function test_guest_cannot_view_vehicle_list(): void
    {
        $response = $this->get(route('vehicles.index'));

        $response->assertRedirect(route('login'));
    }

    // 3. Pengguna hanya melihat kendaraan miliknya
    public function test_user_only_sees_own_vehicles(): void
    {
        $user = $this->createUser();

        $anotherUser = $this->createUser('penggunakedua');

        $ownVehicle = $this->createVehicle($user);

        $otherVehicle = $this->createVehicle($anotherUser);

        $response = $this->actingAs($user)
            ->get(route('vehicles.index'));

        $response->assertStatus(200);

        $response->assertViewHas('vehicles', function ($vehicles) use ($ownVehicle, $otherVehicle) {
            return $vehicles->contains('id_vehicle', $ownVehicle->id_vehicle)
                && !$vehicles->contains('id_vehicle', $otherVehicle->id_vehicle);
        });
    }

    // 4. Pengguna dapat melihat form tambah kendaraan
    public function test_user_can_view_create_vehicle_form(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->get(route('vehicles.create'));

        $response->assertStatus(200);
        $response->assertViewIs('user.vehicles.create');
    }

    // 5. Pengguna dapat menambahkan kendaraan
    public function test_user_can_add_vehicle(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->post(route('vehicles.store'), [
                'merek' => 'Tesla',
                'model' => 'Model 3',
                'nomor_polisi' => 'AB5678EF',
                'tipe_konektor' => 'CCS2',
            ]);

        $response->assertRedirect(route('vehicles.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('vehicles', [
            'id_user' => $user->id_user,
            'merek' => 'Tesla',
            'model' => 'Model 3',
            'nomor_polisi' => 'AB5678EF',
            'tipe_konektor' => 'CCS2',
        ]);
    }

    // 6. Pengguna tidak dapat menambahkan kendaraan dengan data kosong
    public function test_vehicle_fields_are_required(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->post(route('vehicles.store'), [
                'merek' => '',
                'model' => '',
                'nomor_polisi' => '',
                'tipe_konektor' => '',
            ]);

        $response->assertSessionHasErrors([
            'merek',
            'model',
            'nomor_polisi',
            'tipe_konektor',
        ]);
    }

    // 7. Pengguna tidak dapat memasukkan merek terlalu panjang
    public function test_vehicle_brand_cannot_exceed_maximum_length(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->post(route('vehicles.store'), [
                'merek' => str_repeat('A', 51),
                'model' => 'Model 3',
                'nomor_polisi' => 'AB5678EF',
                'tipe_konektor' => 'CCS2',
            ]);

        $response->assertSessionHasErrors('merek');
    }

    // 8. Pengguna dapat melihat form edit kendaraan miliknya
    public function test_user_can_view_edit_vehicle_form(): void
    {
        $user = $this->createUser();

        $vehicle = $this->createVehicle($user);

        $response = $this->actingAs($user)
            ->get(route('vehicles.edit', $vehicle->id_vehicle));

        $response->assertStatus(200);
        $response->assertViewIs('user.vehicles.edit');
    }

    // 9. Pengguna dapat memperbarui kendaraan miliknya
    public function test_user_can_update_vehicle(): void
    {
        $user = $this->createUser();

        $vehicle = $this->createVehicle($user);

        $response = $this->actingAs($user)
            ->put(route('vehicles.update', $vehicle->id_vehicle), [
                'merek' => 'BYD',
                'model' => 'Atto 3',
                'nomor_polisi' => 'AB9999XY',
                'tipe_konektor' => 'CCS2',
            ]);

        $response->assertRedirect(route('vehicles.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('vehicles', [
            'id_vehicle' => $vehicle->id_vehicle,
            'merek' => 'BYD',
            'model' => 'Atto 3',
            'nomor_polisi' => 'AB9999XY',
            'tipe_konektor' => 'CCS2',
        ]);
    }

    // 10. Pengguna tidak dapat memperbarui kendaraan milik orang lain
    public function test_user_cannot_update_another_users_vehicle(): void
    {
        $user = $this->createUser();

        $anotherUser = $this->createUser('penggunakedua');

        $vehicle = $this->createVehicle($anotherUser);

        $response = $this->actingAs($user)
            ->put(route('vehicles.update', $vehicle->id_vehicle), [
                'merek' => 'Tesla',
                'model' => 'Model S',
                'nomor_polisi' => 'AB1111ZZ',
                'tipe_konektor' => 'CCS2',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('vehicles', [
            'id_vehicle' => $vehicle->id_vehicle,
            'merek' => 'Hyundai',
        ]);
    }

    // 11. Pengguna tidak dapat mengakses form edit kendaraan orang lain
    public function test_user_cannot_view_another_users_vehicle(): void
    {
        $user = $this->createUser();

        $anotherUser = $this->createUser('penggunakedua');

        $vehicle = $this->createVehicle($anotherUser);

        $response = $this->actingAs($user)
            ->get(route('vehicles.edit', $vehicle->id_vehicle));

        $response->assertForbidden();
    }

    // 12. Pengguna dapat menghapus kendaraan miliknya
    public function test_user_can_delete_vehicle(): void
    {
        $user = $this->createUser();

        $vehicle = $this->createVehicle($user);

        $response = $this->actingAs($user)
            ->delete(route('vehicles.destroy', $vehicle->id_vehicle));

        $response->assertRedirect(route('vehicles.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('vehicles', [
            'id_vehicle' => $vehicle->id_vehicle,
        ]);
    }

    // 13. Pengguna tidak dapat menghapus kendaraan milik orang lain
    public function test_user_cannot_delete_another_users_vehicle(): void
    {
        $user = $this->createUser();

        $anotherUser = $this->createUser('penggunakedua');

        $vehicle = $this->createVehicle($anotherUser);

        $response = $this->actingAs($user)
            ->delete(route('vehicles.destroy', $vehicle->id_vehicle));

        $response->assertForbidden();

        $this->assertDatabaseHas('vehicles', [
            'id_vehicle' => $vehicle->id_vehicle,
        ]);
    }

    // 14. Guest tidak dapat menambahkan kendaraan
    public function test_guest_cannot_add_vehicle(): void
    {
        $response = $this->post(route('vehicles.store'), [
            'merek' => 'Tesla',
            'model' => 'Model 3',
            'nomor_polisi' => 'AB5678EF',
            'tipe_konektor' => 'CCS2',
        ]);

        $response->assertRedirect(route('login'));

        $this->assertDatabaseCount('vehicles', 0);
    }
}

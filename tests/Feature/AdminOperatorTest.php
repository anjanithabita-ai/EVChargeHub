<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminOperatorTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Membuat akun admin untuk pengujian.
     */
    private function createAdmin(): User
    {
        $unique = Str::lower(Str::random(6));

        return User::create([
            'nama'        => 'Admin Operator Testing',
            'username'    => 'adm' . $unique,
            'email'       => 'adm' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'admin',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * Membuat akun operator untuk pengujian.
     */
    private function createOperator(): User
    {
        $unique = Str::lower(Str::random(6));

        return User::create([
            'nama'          => 'Operator Testing',
            'username'      => 'opr' . $unique,
            'email'         => 'opr' . $unique . '@example.com',
            'nomor_telepon' => '081234567890',
            'password'      => 'password123',
            'role'          => 'operator',
            'status_akun'   => 'aktif',
        ]);
    }

    /**
     * 1. Admin berhasil membuka halaman Kelola Operator.
     */
    public function test_admin_berhasil_membuka_halaman_kelola_operator(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->get(route('admin.operators.index'));

        $response->assertOk();
        $response->assertViewIs('admin.operators.index');
        $response->assertSee('Kelola Operator');
    }

    /**
     * 2. Halaman berhasil menampilkan data operator.
     */
    public function test_halaman_menampilkan_data_operator(): void
    {
        $admin = $this->createAdmin();
        $operator = $this->createOperator();

        $response = $this->actingAs($admin)
            ->get(route('admin.operators.index'));

        $response->assertOk();
        $response->assertSee($operator->nama);
        $response->assertSee($operator->username);
        $response->assertSee($operator->email);
    }

    /**
     * 3. Halaman hanya menampilkan pengguna dengan role operator.
     */
    public function test_halaman_hanya_menampilkan_pengguna_dengan_role_operator(): void
    {
        $admin = $this->createAdmin();
        $operator = $this->createOperator();

        $unique = Str::lower(Str::random(6));

        $user = User::create([
            'nama'        => 'Pengguna Biasa Testing',
            'username'    => 'usr' . $unique,
            'email'       => 'usr' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.operators.index'));

        $response->assertOk();
        $response->assertSee($operator->nama);
        $response->assertDontSee($user->nama);
    }

    /**
     * 4. Admin berhasil menonaktifkan operator.
     */
    public function test_admin_berhasil_menonaktifkan_operator(): void
    {
        $admin = $this->createAdmin();
        $operator = $this->createOperator();

        $response = $this->actingAs($admin)
            ->patch(route('admin.operators.toggle', $operator->id_user));

        $response->assertRedirect(route('admin.operators.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_user'     => $operator->id_user,
            'role'        => 'operator',
            'status_akun' => 'nonaktif',
        ]);
    }

    /**
     * 5. Admin berhasil mengaktifkan kembali operator.
     */
    public function test_admin_berhasil_mengaktifkan_kembali_operator(): void
    {
        $admin = $this->createAdmin();
        $operator = $this->createOperator();

        $operator->status_akun = 'nonaktif';
        $operator->save();

        $response = $this->actingAs($admin)
            ->patch(route('admin.operators.toggle', $operator->id_user));

        $response->assertRedirect(route('admin.operators.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_user'     => $operator->id_user,
            'role'        => 'operator',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * 6. Sistem menolak perubahan status jika ID bukan operator.
     */
    public function test_sistem_menolak_perubahan_status_pengguna_biasa(): void
    {
        $admin = $this->createAdmin();

        $unique = Str::lower(Str::random(6));

        $user = User::create([
            'nama'        => 'Pengguna Biasa Testing',
            'username'    => 'usr' . $unique,
            'email'       => 'usr' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('admin.operators.toggle', $user->id_user));

        $response->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id_user'     => $user->id_user,
            'role'        => 'user',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * 7. Pengguna biasa tidak dapat membuka Kelola Operator.
     */
    public function test_user_tidak_dapat_mengakses_kelola_operator(): void
    {
        $unique = Str::lower(Str::random(6));

        $user = User::create([
            'nama'        => 'User Testing',
            'username'    => 'usr' . $unique,
            'email'       => 'usr' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($user)
            ->get(route('admin.operators.index'));

        $response->assertForbidden();
    }

    /**
     * 8. Operator tidak dapat membuka Kelola Operator.
     */
    public function test_operator_tidak_dapat_mengakses_kelola_operator(): void
    {
        $operator = $this->createOperator();

        $response = $this->actingAs($operator)
            ->get(route('admin.operators.index'));

        $response->assertForbidden();
    }

    /**
     * 9. Pengunjung tanpa login diarahkan ke halaman login.
     */
    public function test_pengunjung_tanpa_login_diarahkan_ke_login(): void
    {
        $response = $this->get(route('admin.operators.index'));

        $response->assertRedirect(route('login'));
    }
}
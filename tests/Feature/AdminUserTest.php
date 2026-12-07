<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Membuat akun admin untuk kebutuhan pengujian.
     */
    private function createAdmin(): User
    {
        $unique = Str::lower(Str::random(6));

        return User::create([
            'nama'        => 'Admin Testing',
            'username'    => 'adm' . $unique,
            'email'       => 'adm' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'admin',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * Membuat akun pengguna untuk kebutuhan pengujian.
     */
    private function createUser(): User
    {
        $unique = Str::lower(Str::random(6));

        return User::create([
            'nama'          => 'Pengguna Testing',
            'username'      => 'usr' . $unique,
            'email'         => 'usr' . $unique . '@example.com',
            'nomor_telepon' => '081234567890',
            'password'      => 'password123',
            'role'          => 'user',
            'status_akun'   => 'aktif',
        ]);
    }

    /**
     * 1. Admin berhasil membuka halaman Kelola Pengguna.
     */
    public function test_admin_berhasil_membuka_halaman_kelola_pengguna(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertViewIs('admin.users.index');
        $response->assertSee('Kelola Pengguna');
        $response->assertSee('Data Pengguna');
    }

    /**
     * 2. Halaman menampilkan data pengguna.
     */
    public function test_halaman_menampilkan_data_pengguna(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee($user->nama);
        $response->assertSee($user->username);
        $response->assertSee($user->email);
    }

    /**
     * 3. Admin berhasil mencari pengguna.
     */
    public function test_admin_dapat_mencari_pengguna(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.users.index', [
                'search' => $user->username,
            ]));

        $response->assertOk();
        $response->assertSee($user->nama);
        $response->assertSee($user->username);
    }

    /**
     * 4. Admin dapat memfilter pengguna berdasarkan role.
     */
    public function test_admin_dapat_memfilter_pengguna_berdasarkan_role(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.users.index', [
                'role' => 'user',
            ]));

        $response->assertOk();
        $response->assertSee($user->nama);
    }

    /**
     * 5. Admin dapat memfilter pengguna berdasarkan status akun.
     */
    public function test_admin_dapat_memfilter_pengguna_berdasarkan_status(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.users.index', [
                'status_akun' => 'aktif',
            ]));

        $response->assertOk();
        $response->assertSee($user->nama);
    }

    /**
     * 6. Admin berhasil membuka halaman tambah pengguna.
     */
    public function test_admin_berhasil_membuka_halaman_tambah_pengguna(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->get(route('admin.users.create'));

        $response->assertOk();
        $response->assertViewIs('admin.users.create');
    }

    /**
     * 7. Admin berhasil menambahkan pengguna baru.
     */
    public function test_admin_berhasil_menambahkan_pengguna(): void
    {
        $admin = $this->createAdmin();
        $unique = Str::lower(Str::random(6));

        $data = [
            'nama'                  => 'Pengguna Baru Testing',
            'username'              => 'new' . $unique,
            'email'                 => 'new' . $unique . '@example.com',
            'nomor_telepon'         => '081234567890',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'user',
            'status_akun'           => 'aktif',
        ];

        $response = $this->actingAs($admin)
            ->post(route('admin.users.store'), $data);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'username' => $data['username'],
            'email'    => $data['email'],
            'nama'     => $data['nama'],
            'role'     => 'user',
        ]);

        $this->assertTrue(
            Hash::check(
                'password123',
                User::where('username', $data['username'])->first()->password
            )
        );
    }

    /**
     * 8. Sistem menolak penambahan pengguna dengan data tidak valid.
     */
    public function test_sistem_menolak_penambahan_pengguna_dengan_data_tidak_valid(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'nama'                  => '',
                'username'              => '',
                'email'                 => 'email-tidak-valid',
                'password'              => '123',
                'password_confirmation' => '456',
                'role'                  => 'tidak-valid',
                'status_akun'           => 'tidak-valid',
            ]);

        $response->assertSessionHasErrors([
            'nama',
            'username',
            'email',
            'password',
            'role',
            'status_akun',
        ]);
    }

    /**
     * 9. Admin berhasil membuka halaman edit pengguna.
     */
    public function test_admin_berhasil_membuka_halaman_edit_pengguna(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin)
            ->get(route('admin.users.edit', $user->id_user));

        $response->assertOk();
        $response->assertViewIs('admin.users.edit');
        $response->assertSee($user->nama);
    }

    /**
     * 10. Admin berhasil memperbarui data pengguna.
     */
    public function test_admin_berhasil_memperbarui_data_pengguna(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $data = [
            'nama'          => 'Nama Pengguna Diperbarui',
            'username'      => $user->username,
            'email'         => $user->email,
            'nomor_telepon' => '089876543210',
            'password'      => '',
            'password_confirmation' => '',
            'role'          => 'user',
            'status_akun'   => 'aktif',
        ];

        $response = $this->actingAs($admin)
            ->put(route('admin.users.update', $user->id_user), $data);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_user'       => $user->id_user,
            'nama'          => 'Nama Pengguna Diperbarui',
            'nomor_telepon' => '089876543210',
        ]);
    }

    /**
     * 11. Admin berhasil mengubah status akun pengguna.
     */
    public function test_admin_berhasil_mengubah_status_pengguna(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $user->id_user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_user'     => $user->id_user,
            'status_akun' => 'nonaktif',
        ]);
    }

    /**
     * 12. Admin tidak dapat menonaktifkan akun sendiri.
     */
    public function test_admin_tidak_dapat_menonaktifkan_akun_sendiri(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $admin->id_user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id_user'     => $admin->id_user,
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * 13. Admin berhasil menghapus pengguna.
     */
    public function test_admin_berhasil_menghapus_pengguna(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        $response = $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user->id_user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', [
            'id_user' => $user->id_user,
        ]);
    }

    /**
     * 14. Admin tidak dapat menghapus akun sendiri.
     */
    public function test_admin_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin->id_user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id_user' => $admin->id_user,
            'role'    => 'admin',
        ]);
    }

    /**
     * 15. Pengguna biasa tidak dapat mengakses Kelola Pengguna.
     */
    public function test_user_tidak_dapat_mengakses_kelola_pengguna(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    /**
     * 16. Operator tidak dapat mengakses Kelola Pengguna.
     */
    public function test_operator_tidak_dapat_mengakses_kelola_pengguna(): void
    {
        $unique = Str::lower(Str::random(6));

        $operator = User::create([
            'nama'        => 'Operator Testing',
            'username'    => 'opr' . $unique,
            'email'       => 'opr' . $unique . '@example.com',
            'password'    => 'password123',
            'role'        => 'operator',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($operator)
            ->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    /**
     * 17. Pengunjung tanpa login diarahkan ke halaman login.
     */
    public function test_pengunjung_tanpa_login_diarahkan_ke_login(): void
    {
        $response = $this->get(route('admin.users.index'));

        $response->assertRedirect(route('login'));
    }
}

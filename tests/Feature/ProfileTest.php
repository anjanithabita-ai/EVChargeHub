<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::create([
            'nama' => 'Pengguna Test',
            'username' => 'penggunatest',
            'email' => 'pengguna@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);
    }

    // 1. Pengguna yang sudah login dapat melihat halaman profil
    public function test_user_can_view_profile(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->get(route('profile.edit'));

        $response->assertStatus(200);
        $response->assertViewIs('user.profile');
    }

    // 2. Pengguna yang belum login tidak dapat melihat profil
    public function test_guest_cannot_view_profile(): void
    {
        $response = $this->get(route('profile.edit'));

        $response->assertRedirect(route('login'));
    }

    // 3. Pengguna dapat memperbarui data profil
    public function test_user_can_update_profile(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Nama Baru',
                'username' => 'namabaru',
                'email' => 'namabaru@test.com',
                'nomor_telepon' => '081234567890',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama' => 'Nama Baru',
            'username' => 'namabaru',
            'email' => 'namabaru@test.com',
            'nomor_telepon' => '081234567890',
        ]);
    }

    // 4. Pengguna dapat mempertahankan username dan email miliknya
    public function test_user_can_keep_existing_username_and_email(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Nama Diperbarui',
                'username' => 'penggunatest',
                'email' => 'pengguna@test.com',
                'nomor_telepon' => '',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHasNoErrors();
    }

    // 5. Pengguna tidak dapat menggunakan username milik pengguna lain
    public function test_user_cannot_use_another_users_username(): void
    {
        $user = $this->createUser();

        User::create([
            'nama' => 'Pengguna Kedua',
            'username' => 'penggunakedua',
            'email' => 'kedua@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Nama Baru',
                'username' => 'penggunakedua',
                'email' => 'pengguna@test.com',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertSessionHasErrors('username');
    }

    // 6. Pengguna tidak dapat menggunakan email milik pengguna lain
    public function test_user_cannot_use_another_users_email(): void
    {
        $user = $this->createUser();

        User::create([
            'nama' => 'Pengguna Kedua',
            'username' => 'penggunakedua',
            'email' => 'kedua@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Nama Baru',
                'username' => 'penggunatest',
                'email' => 'kedua@test.com',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertSessionHasErrors('email');
    }

    // 7. Pengguna tidak dapat menyimpan profil tanpa nama
    public function test_profile_name_is_required(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => '',
                'username' => 'penggunatest',
                'email' => 'pengguna@test.com',
            ]);

        $response->assertSessionHasErrors('nama');
    }

    // 8. Pengguna dapat mengganti password
    public function test_user_can_update_password(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Pengguna Test',
                'username' => 'penggunatest',
                'email' => 'pengguna@test.com',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ]);

        $response->assertRedirect(route('profile.edit'));

        $this->assertTrue(
            Hash::check('passwordbaru123', $user->fresh()->password)
        );
    }

    // 9. Pengguna tidak dapat mengganti password jika konfirmasi berbeda
    public function test_password_confirmation_must_match(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Pengguna Test',
                'username' => 'penggunatest',
                'email' => 'pengguna@test.com',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordsalah',
            ]);

        $response->assertSessionHasErrors('password');
    }

    // 10. Pengguna dapat mengunggah foto profil
    public function test_user_can_update_profile_photo(): void
    {
        Storage::fake('public');

        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->post(route('profile.photo.update'), [
                'foto' => UploadedFile::fake()->image('profil.jpg'),
            ]);

        $response->assertSessionHas('success');

        $user->refresh();

        $this->assertNotNull($user->foto);
        Storage::disk('public')->assertExists($user->foto);
    }

    // 11. Pengguna tidak dapat mengunggah file selain gambar
    public function test_user_cannot_upload_non_image_profile_photo(): void
    {
        Storage::fake('public');

        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->post(route('profile.photo.update'), [
                'foto' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ]);

        $response->assertSessionHasErrors('foto');
    }
}

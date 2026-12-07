<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAuditLogTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(string $role = 'admin'): User
    {
        $unique = Str::lower(Str::random(6));

        return User::create([
            'nama' => ucfirst($role) . ' Testing ' . $unique,
            'username' => $role . '_' . $unique,
            'email' => $role . '_' . $unique . '@example.com',
            'password' => 'password123',
            'role' => $role,
            'status_akun' => 'aktif',
        ]);
    }

    public function test_admin_dapat_membuka_halaman_audit_log_dengan_sidebar_terpadu(): void
    {
        $admin = $this->createUser('admin');

        AuditLog::create([
            'id_user' => $admin->id_user,
            'nama_user' => $admin->nama,
            'role' => 'admin',
            'aktivitas' => 'Tambah Data',
            'modul' => 'Charging Station',
            'deskripsi' => 'Menambahkan data station baru.',
            'method' => 'POST',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'));

        $response->assertOk();
        $response->assertViewIs('admin.audit-logs.index');
        $response->assertSee('Riwayat Aktivitas Sistem');
        $response->assertSee('EVChargeHub');
        $response->assertSee(route('admin.dashboard'), false);
        $response->assertSee(route('admin.users.index'), false);
        $response->assertSee(route('admin.operators.index'), false);
        $response->assertSee(route('admin.charging-stations.index'), false);
        $response->assertSee(route('admin.chargers.index'), false);
        $response->assertSee(route('admin.reviews.index'), false);
        $response->assertSee(route('admin.audit-logs.index'), false);

        $this->assertMatchesRegularExpression(
            '/<a\s+href="' . preg_quote(route('admin.audit-logs.index'), '/') . '"\s+class="menu-item active"/',
            $response->getContent()
        );
    }

    public function test_semua_halaman_fitur_admin_memiliki_tautan_sidebar_audit_log(): void
    {
        $admin = $this->createUser('admin');
        $auditLogUrl = route('admin.audit-logs.index');

        $routes = [
            'admin.dashboard',
            'admin.users.index',
            'admin.users.create',
            'admin.operators.index',
            'admin.charging-stations.index',
            'admin.charging-stations.create',
            'admin.chargers.index',
            'admin.chargers.create',
            'admin.reviews.index',
        ];

        foreach ($routes as $routeName) {
            $response = $this->actingAs($admin)->get(route($routeName));

            $response->assertOk();
            $response->assertSee($auditLogUrl, false);
            $response->assertSee('Audit Log');
        }
    }

    public function test_non_admin_tidak_dapat_mengakses_audit_log(): void
    {
        $user = $this->createUser('user');
        $operator = $this->createUser('operator');

        $this->actingAs($user)
            ->get(route('admin.audit-logs.index'))
            ->assertForbidden();

        $this->actingAs($operator)
            ->get(route('admin.audit-logs.index'))
            ->assertForbidden();
    }

    public function test_pengunjung_tanpa_login_diarahkan_ke_login_saat_mengakses_audit_log(): void
    {
        $this->get(route('admin.audit-logs.index'))
            ->assertRedirect(route('login'));
    }
}

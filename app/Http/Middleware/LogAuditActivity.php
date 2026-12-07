<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAuditActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        // Simpan pengguna sebelum request diproses.
        // Berguna untuk mendeteksi aktivitas logout.
        $userBefore = $request->user();

        $response = $next($request);

        // Hanya catat request yang berhasil.
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        // Hanya catat aktivitas yang mengubah data.
        if (!in_array($request->method(), [
            'POST',
            'PUT',
            'PATCH',
            'DELETE'
        ])) {
            return $response;
        }

        // Ambil pengguna setelah request diproses.
        // Berguna untuk mendeteksi aktivitas login.
        $user = $request->user() ?? $userBefore;

        if (!$user) {
            return $response;
        }

        $route = $request->route();

        $routeName = $route
            ? ($route->getName() ?? '')
            : '';

        $method = $request->method();

        // Tentukan jenis aktivitas.
        if ($routeName === 'login.process') {

            // Login hanya dicatat jika autentikasi berhasil.
            if (!$request->user()) {
                return $response;
            }

            $aktivitas = 'Login';

        } elseif ($routeName === 'logout') {

            $aktivitas = 'Logout';

        } elseif (
            $routeName === 'admin.operators.toggle'
        ) {

            $aktivitas = 'Mengubah Status Operator';

        } elseif ($method === 'POST') {

            $aktivitas = 'Menambahkan Data';

        } elseif ($method === 'PUT' || $method === 'PATCH') {

            $aktivitas = 'Memperbarui Data';

        } elseif ($method === 'DELETE') {

            $aktivitas = 'Menghapus Data';

        } else {

            $aktivitas = 'Aktivitas Sistem';
        }

        // Tentukan modul berdasarkan nama route.
        $modul = $this->getModule($routeName, $request);

        // Buat deskripsi aktivitas.
        $deskripsi = $this->getDescription(
            $aktivitas,
            $modul,
            $request
        );

        // Simpan aktivitas ke database.
        AuditLog::create([
            'id_user' => $user->id_user,
            'nama_user' => $user->nama ?? $user->name ?? 'Pengguna',
            'role' => $user->role ?? 'user',
            'aktivitas' => $aktivitas,
            'modul' => $modul,
            'deskripsi' => $deskripsi,
            'method' => $method,
            'ip_address' => $request->ip(),
            'user_agent' => substr(
                (string) $request->userAgent(),
                0,
                5000
            ),
        ]);

        return $response;
    }

    /**
     * Menentukan modul aktivitas.
     */
    private function getModule(
        string $routeName,
        Request $request
    ): string {

        $modules = [
            'admin.operators' => 'Kelola Operator',
            'admin.users' => 'Kelola Pengguna',
            'admin.chargers' => 'Kelola Charger',
            'admin.charging-stations' => 'Charging Station',
            'admin.audit-logs' => 'Audit Log',
            'operator.chargers' => 'Kelola Charger',
            'operator.sessions' => 'Monitoring Charging',
            'operator.profile' => 'Profil Operator',
            'user.vehicles' => 'Kendaraan',
            'vehicles' => 'Kendaraan',
            'charging' => 'Charging',
            'payment' => 'Pembayaran',
            'station.reviews' => 'Ulasan Station',
            'login' => 'Autentikasi',
            'logout' => 'Autentikasi',
            'register' => 'Registrasi',
        ];

        foreach ($modules as $prefix => $name) {
            if (
                $routeName === $prefix ||
                str_starts_with($routeName, $prefix . '.')
            ) {
                return $name;
            }
        }

        if (str_starts_with($routeName, 'admin.')) {
            return 'Administrasi';
        }

        if (str_starts_with($routeName, 'operator.')) {
            return 'Operasional Operator';
        }

        if (str_starts_with($routeName, 'user.')) {
            return 'Pengguna';
        }

        return 'Sistem';
    }

    /**
     * Membuat deskripsi aktivitas.
     */
    private function getDescription(
        string $aktivitas,
        string $modul,
        Request $request
    ): string {

        if ($aktivitas === 'Login') {
            return 'Pengguna berhasil masuk ke sistem EVChargeHub.';
        }

        if ($aktivitas === 'Logout') {
            return 'Pengguna keluar dari sistem EVChargeHub.';
        }

        if ($aktivitas === 'Mengubah Status Operator') {
            return 'Admin mengubah status akun operator.';
        }

        return $aktivitas . ' pada modul ' . $modul .
            ' melalui halaman ' . $request->path() . '.';
    }
}

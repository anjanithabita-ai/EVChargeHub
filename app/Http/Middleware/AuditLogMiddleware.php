<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;
use Symfony\Component\HttpFoundation\Response;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Catat aktivitas yang mengubah data.
        if (
            in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE']) &&
            Auth::check() &&
            $response->getStatusCode() < 400
        ) {
            $user = Auth::user();

            $path = $request->path();
            $method = $request->method();

            // Menentukan modul berdasarkan URL.
            if (str_contains($path, 'chargers')) {
                $modul = 'Kelola Charger';
            } elseif (str_contains($path, 'charging-stations')) {
                $modul = 'Charging Station';
            } elseif (str_contains($path, 'operators')) {
                $modul = 'Kelola Operator';
            } elseif (str_contains($path, 'users')) {
                $modul = 'Kelola Pengguna';
            } elseif (str_contains($path, 'profile')) {
                $modul = 'Profil';
            } elseif (str_contains($path, 'charging')) {
                $modul = 'Charging';
            } elseif (str_contains($path, 'payment')) {
                $modul = 'Pembayaran';
            } elseif (str_contains($path, 'vehicles')) {
                $modul = 'Kendaraan';
            } elseif (str_contains($path, 'reviews')) {
                $modul = 'Ulasan';
            } else {
                $modul = 'Aktivitas Sistem';
            }

            // Menentukan jenis aktivitas.
            $aktivitas = match ($method) {
                'POST' => 'Tambah Data',
                'PUT', 'PATCH' => 'Perbarui Data',
                'DELETE' => 'Hapus Data',
                default => 'Aktivitas',
            };

            AuditLog::create([
                'id_user' => $user->id_user,
                'nama_user' => $user->nama,
                'role' => $user->role,
                'aktivitas' => $aktivitas,
                'modul' => $modul,
                'deskripsi' => $user->nama . ' melakukan ' .
                    strtolower($aktivitas) . ' pada modul ' . $modul . '.',
                'method' => $method,
                'ip_address' => $request->ip(),
                'user_agent' => substr(
                    (string) $request->userAgent(),
                    0,
                    255
                ),
            ]);
        }

        return $response;
    }
}

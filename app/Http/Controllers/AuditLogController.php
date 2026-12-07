<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        // Validasi filter
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:admin,operator,user'],
            'modul' => ['nullable', 'string', 'max:100'],
            'tanggal' => ['nullable', 'date'],
        ]);

        // Query utama aktivitas
        $query = AuditLog::query();

        // Filter pencarian
        if (!empty($filters['q'])) {
            $search = $filters['q'];

            $query->where(function ($q) use ($search) {
                $q->where('nama_user', 'like', "%{$search}%")
                    ->orWhere('aktivitas', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter role
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        // Filter modul
        if (!empty($filters['modul'])) {
            $query->where('modul', $filters['modul']);
        }

        // Filter satu tanggal eksekusi
        if (!empty($filters['tanggal'])) {
            $query->whereDate('created_at', $filters['tanggal']);
        }

        // Ringkasan aktivitas
        $totalActivities = AuditLog::count();

        $todayActivities = AuditLog::whereDate(
            'created_at',
            today()
        )->count();

        // Daftar aktivitas
        $logs = $query
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        // Pilihan role selalu tersedia
        $roles = [
            'admin',
            'operator',
            'user',
        ];

        // Daftar modul menyesuaikan role yang dipilih
        $moduleQuery = AuditLog::query()
            ->whereNotNull('modul')
            ->where('modul', '!=', '');

        if (!empty($filters['role'])) {
            $moduleQuery->where('role', $filters['role']);
        }

        $modules = $moduleQuery
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        return view('admin.audit-logs.index', compact(
            'totalActivities',
            'todayActivities',
            'logs',
            'roles',
            'modules'
        ));
    }
}

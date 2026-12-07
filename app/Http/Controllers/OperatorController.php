<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OperatorController extends Controller
{
    /**
     * Menampilkan seluruh data pengguna dengan role operator.
     */
    public function index(): View
    {
        // Mengambil data operator dari tabel users.
        $operators = User::where('role', 'operator')
            ->orderBy('nama', 'asc')
            ->get();

        // Menghitung jumlah seluruh operator.
        $totalOperator = $operators->count();

        // Menghitung operator dengan status aktif.
        $totalAktif = $operators->where('status_akun', 'aktif')->count();

        // Menghitung operator dengan status nonaktif.
        $totalNonaktif = $operators->where('status_akun', 'nonaktif')->count();

        return view('admin.operators.index', compact(
            'operators',
            'totalOperator',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /**
     * Mengubah status akun operator.
     */
    public function toggleStatus($id): RedirectResponse
    {
        // Mencari pengguna berdasarkan ID dan role operator.
        $operator = User::where('id_user', $id)
            ->where('role', 'operator')
            ->firstOrFail();

        // Mengubah status aktif menjadi nonaktif, atau sebaliknya.
        $operator->status_akun = $operator->status_akun === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        $operator->save();

        return redirect()
            ->route('admin.operators.index')
            ->with(
                'success',
                'Status operator ' . $operator->nama . ' berhasil diperbarui menjadi ' . $operator->status_akun . '.'
            );
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminOperatorController extends Controller
{
    /**
     * Menampilkan data operator dari tabel users
     * dan mengambil lokasi dari tabel operators.
     */
    public function index(): View
    {
        $operators = DB::table('users as u')
            ->leftJoin('operators as o', 'o.nama_operator', '=', 'u.nama')
            ->leftJoin('locations as l', 'l.id_location', '=', 'o.id_location')
            ->where('u.role', 'operator')
            ->select(
                'u.id_user',
                'u.nama',
                'u.email',
                'u.username',
                'u.status_akun',
                'l.nama_lokasi'
            )
            ->orderBy('u.nama', 'asc')
            ->get();

        return view('admin.operators.index', compact('operators'));
    }

    /**
     * Mengaktifkan atau menonaktifkan akun operator.
     * Perubahan dilakukan langsung pada tabel users.
     */
    public function toggleStatus($id): RedirectResponse
    {
        $operator = User::where('id_user', $id)
            ->where('role', 'operator')
            ->firstOrFail();

        $operator->status_akun = $operator->status_akun === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        $operator->save();

        return redirect()
            ->route('admin.operators.index')
            ->with(
                'success',
                'Status akun operator ' . $operator->nama .
                ' berhasil diperbarui menjadi ' . $operator->status_akun . '.'
            );
    }
}

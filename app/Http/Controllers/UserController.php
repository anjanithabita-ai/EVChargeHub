<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status_akun')) {
            $query->where('status_akun', $request->status_akun);
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::where('role', 'user')->count();
        $totalOperators = User::where('role', 'operator')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalAktif = User::where('status_akun', 'aktif')->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalOperators',
            'totalAdmins',
            'totalAktif'
        ));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'user', 'operator'])],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id): View
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'user', 'operator'])],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        if (auth()->id() === $user->id_user) {
            if ($validated['role'] !== 'admin') {
                return back()->withInput()->withErrors([
                    'role' => 'Kamu tidak dapat mengubah role akun admin yang sedang digunakan.'
                ]);
            }

            if ($validated['status_akun'] !== 'aktif') {
                return back()->withInput()->withErrors([
                    'status_akun' => 'Kamu tidak dapat menonaktifkan akun yang sedang digunakan.'
                ]);
            }
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus($id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id_user) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Kamu tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $user->status_akun = $user->status_akun === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Status akun berhasil diperbarui.');
    }

    public function destroy($id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id_user) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Kamu tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}

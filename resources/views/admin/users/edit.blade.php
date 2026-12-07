<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna - EVChargeHub</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { font-family: Arial, sans-serif; background: #f4f7f6; color: #333; }

@include('admin.partials.sidebar-styles')

        .main { margin-left: 250px; padding: 25px 30px; }
        .topbar { display: flex; justify-content: space-between; margin-bottom: 25px; }
        .topbar h2 { color: #00695c; }
        .admin-info { font-size: 14px; color: #555; }

        .panel {
            background: white; padding: 25px; border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05); max-width: 850px;
        }

        .panel h3 { color: #00695c; margin-bottom: 8px; }
        .description { color: #777; font-size: 13px; margin-bottom: 25px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: 1 / -1; }

        label { font-size: 13px; font-weight: bold; }

        input, select {
            padding: 11px; border: 1px solid #ddd; border-radius: 6px;
            font-size: 14px; width: 100%;
        }

        input:focus, select:focus { outline: 1px solid #008577; border-color: #008577; }

        .hint { font-size: 11px; color: #888; }
        .error { color: #c62828; font-size: 12px; }

        .actions { display: flex; gap: 10px; margin-top: 25px; }

        .btn {
            padding: 11px 18px; border-radius: 6px; border: none;
            text-decoration: none; cursor: pointer; font-size: 13px;
        }

        .btn-primary { background: #008577; color: white; }
        .btn-secondary { background: #eee; color: #444; }

        @media(max-width: 600px) {
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main { margin-left: 0; padding: 18px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
        }
    </style>
</head>
<body>

@include('admin.partials.sidebar')

<main class="main">
    <div class="topbar">
        <h2>Kelola Pengguna</h2>
        <div class="admin-info">{{ auth()->user()->nama ?? 'Administrator' }}</div>
    </div>

    <div class="panel">
        <h3>Edit Data Pengguna</h3>
        <p class="description">Perbarui informasi akun pengguna EVChargeHub.</p>

        <form action="{{ route('admin.users.update', $user->id_user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required>
                    @error('nama') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
                    @error('username') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}">
                    @error('nomor_telepon') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password">
                    <span class="hint">Kosongkan jika tidak ingin mengubah password.</span>
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                        <option value="operator" {{ old('role', $user->role) == 'operator' ? 'selected' : '' }}>Operator</option>
                    </select>
                    @error('role') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Status Akun</label>
                    <select name="status_akun" required>
                        <option value="aktif" {{ old('status_akun', $user->status_akun) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status_akun', $user->status_akun) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status_akun') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>
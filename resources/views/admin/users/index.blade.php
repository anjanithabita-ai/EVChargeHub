<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - EVChargeHub</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f8f7;
            color: #163b35;
        }

        /* LAYOUT UTAMA */
        .layout {
            display: flex;
            min-height: 100vh;
        }

@include('admin.partials.sidebar-styles')

        /* KONTEN UTAMA */
        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            min-height: 76px;
            background: white;
            border-bottom: 1px solid #e4ebe8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 32px;
        }

        .page-title {
            font-size: 21px;
            font-weight: bold;
            color: #123f37;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification,
        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .notification {
            background: #e9faf4;
        }

        .profile-icon {
            background: #dff7ed;
        }

        .admin-name {
            font-size: 13px;
            font-weight: bold;
            color: #16483f;
        }

        /* KONTEN HALAMAN */
        .content {
            padding: 30px 32px 50px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .page-header h2 {
            font-size: 22px;
            color: #07594d;
        }

        .page-header p {
            color: #718681;
            font-size: 14px;
            margin-top: 7px;
            line-height: 1.6;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-family: Arial, sans-serif;
            white-space: nowrap;
        }

        .btn-primary {
            background: #008577;
            color: white;
        }

        .btn-primary:hover {
            background: #00695c;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 17px;
            border: 1px solid #e4eeeb;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
            min-width: 0;
        }

        .stat-card p {
            font-size: 13px;
            color: #718681;
            margin-bottom: 10px;
        }

        .stat-card h3 {
            font-size: 25px;
            color: #00896e;
        }

        /* PANEL TABEL */
        .panel {
            background: white;
            padding: 22px;
            border-radius: 17px;
            border: 1px solid #e4eeeb;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
        }

        /* FILTER */
        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filters input,
        .filters select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
            font-family: Arial, sans-serif;
            background: white;
        }

        .filters input {
            flex: 1;
            min-width: 180px;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #1565c0;
        }

        /* TABEL */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f1f7f6;
            color: #00695c;
            font-weight: bold;
        }

        td {
            color: #455c56;
        }

        /* BADGE */
        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .aktif {
            background: #e0f2f1;
            color: #00695c;
        }

        .nonaktif {
            background: #ffebee;
            color: #c62828;
        }

        .role-admin {
            background: #e8eaf6;
            color: #3949ab;
        }

        .role-user {
            background: #e3f2fd;
            color: #1565c0;
        }

        .role-operator {
            background: #fff3e0;
            color: #ef6c00;
        }

        /* AKSI */
        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-toggle {
            background: #fff3e0;
            color: #e65100;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
        }

        /* ALERT */
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e0f2f1;
            color: #00695c;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
        }

        /* DATA KOSONG */
        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        .pagination {
            margin-top: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content {
                padding-left: 24px;
                padding-right: 24px;
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .topbar {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: fixed;
                width: 220px;
                height: 100vh;
                min-height: 100vh;
            }

            .main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .content {
                padding: 20px 16px 35px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .admin-name {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    @include('admin.partials.sidebar')

    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="page-title">Kelola Pengguna</div>

            <div class="admin-profile">
                <div class="notification">🔔</div>
                <div class="profile-icon">👤</div>

                <div class="admin-name">
                    {{ auth()->user()->nama ?? auth()->user()->name ?? 'Administrator' }}
                </div>
            </div>

        </header>

        <div class="content">

            <!-- HEADER HALAMAN -->
            <div class="page-header">

                <div>
                    <h2>Data Pengguna</h2>
                    <p>
                        Kelola akun administrator, pengguna, dan operator EVChargeHub.
                    </p>
                </div>

                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    + Tambah Pengguna
                </a>

            </div>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- STATISTIK -->
            <div class="stats">

                <div class="stat-card">
                    <p>Total Pengguna</p>
                    <h3>{{ $totalUsers }}</h3>
                </div>

                <div class="stat-card">
                    <p>Total Operator</p>
                    <h3>{{ $totalOperators }}</h3>
                </div>

                <div class="stat-card">
                    <p>Total Admin</p>
                    <h3>{{ $totalAdmins }}</h3>
                </div>

                <div class="stat-card">
                    <p>Akun Aktif</p>
                    <h3>{{ $totalAktif }}</h3>
                </div>

            </div>

            <!-- TABEL PENGGUNA -->
            <div class="panel">

                <!-- FILTER DAN PENCARIAN -->
                <form action="{{ route('admin.users.index') }}" method="GET" class="filters">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama, username, atau email..."
                        value="{{ request('search') }}"
                    >

                    <select name="role">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>
                            User
                        </option>
                        <option value="operator" {{ request('role') == 'operator' ? 'selected' : '' }}>
                            Operator
                        </option>
                    </select>

                    <select name="status_akun">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status_akun') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ request('status_akun') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="btn btn-edit">
                        Reset
                    </a>

                </form>

                <!-- TABEL -->
                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Nomor Telepon</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($users as $index => $user)

                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>

                                    <td>{{ $user->nama }}</td>

                                    <td>{{ $user->username }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>{{ $user->nomor_telepon ?? '-' }}</td>

                                    <td>
                                        <span class="badge role-{{ $user->role }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge {{ $user->status_akun }}">
                                            {{ ucfirst($user->status_akun) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions">

                                            <a
                                                href="{{ route('admin.users.edit', $user->id_user) }}"
                                                class="btn btn-edit"
                                            >
                                                Edit
                                            </a>

                                            @if(auth()->id() !== $user->id_user)

                                                <form
                                                    action="{{ route('admin.users.toggle', $user->id_user) }}"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-toggle">
                                                        {{ $user->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                                <form
                                                    action="{{ route('admin.users.destroy', $user->id_user) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->nama) }}?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-delete">
                                                        Hapus
                                                    </button>
                                                </form>

                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="empty">
                                        Belum ada data pengguna yang ditemukan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="pagination">
                    {{ $users->links() }}
                </div>

            </div>

        </div>
    </main>

</div>

</body>
</html>

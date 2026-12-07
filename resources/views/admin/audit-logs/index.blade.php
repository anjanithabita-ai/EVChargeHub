<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log - EVChargeHub</title>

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

        .layout {
            display: flex;
            min-height: 100vh;
        }

@include('admin.partials.sidebar-styles')

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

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

        .content {
            padding: 30px 32px 50px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #07594d;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #718681;
            font-size: 14px;
            line-height: 1.6;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid #e4eeeb;
            border-radius: 17px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
        }

        .summary-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #e0f7ef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .summary-info small {
            display: block;
            color: #718681;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .summary-info strong {
            font-size: 25px;
            color: #00896e;
        }

        .card {
            background: white;
            border: 1px solid #e4eeeb;
            border-radius: 17px;
            padding: 23px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
            margin-bottom: 22px;
        }

        .card-title {
            color: #124d43;
            font-size: 17px;
            margin-bottom: 18px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #54736c;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 42px;
            border: 1px solid #dce8e3;
            border-radius: 9px;
            padding: 0 12px;
            font-family: inherit;
            font-size: 13px;
            color: #315f57;
            background: white;
        }

        .filter-actions {
            display: flex;
            align-items: end;
            gap: 9px;
        }

        .btn {
            border: none;
            border-radius: 9px;
            padding: 12px 17px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background: #00896e;
            color: white;
        }

        .btn-secondary {
            background: #eaf3ef;
            color: #315f57;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #f1f8f5;
        }

        th {
            color: #315f57;
            font-size: 12px;
            text-align: left;
            padding: 15px 12px;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf2ef;
            font-size: 13px;
            color: #526c65;
            vertical-align: top;
        }

        tbody tr:hover {
            background: #f9fcfa;
        }

        .user-name {
            color: #16483f;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .user-role {
            font-size: 11px;
            color: #718681;
            text-transform: capitalize;
        }

        .activity {
            color: #087c64;
            font-weight: bold;
        }

        .description {
            max-width: 250px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .module {
            display: inline-block;
            background: #e6f6ef;
            color: #08765e;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #849791;
        }

        .empty-state strong {
            display: block;
            color: #315f57;
            margin-bottom: 8px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: #718681;
        }

        .pagination nav a,
        .pagination nav span {
            padding: 7px 11px;
            border-radius: 7px;
            text-decoration: none;
        }

        .pagination nav a {
            background: #eaf3ef;
            color: #08765e;
        }

        .pagination nav span[aria-current="page"] {
            background: #00896e;
            color: white;
        }

        @media (max-width: 1000px) {
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .content {
                padding: 24px 20px;
            }
        }

        @media (max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .summary-grid,
            .filter-form {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 0 18px;
            }

            .admin-name {
                display: none;
            }

            .content {
                padding: 20px;
            }

            .filter-actions {
                align-items: stretch;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    @include('admin.partials.sidebar')

    <!-- MAIN -->
    <main class="main">

        <header class="topbar">
            <div class="page-title">Audit Log</div>

            <div class="admin-profile">
                <div class="notification">🔔</div>
                <div class="profile-icon">👤</div>
                <div class="admin-name">
                    {{ auth()->user()->nama ?? auth()->user()->name ?? 'Administrator' }}
                </div>
            </div>
        </header>

        <div class="content">

            <section class="page-heading">
                <h1>Riwayat Aktivitas Sistem</h1>
                <p>
                    Pantau dan telusuri aktivitas pengguna yang tercatat
                    dalam sistem EVChargeHub.
                </p>
            </section>

            <!-- SUMMARY -->
            <div class="summary-grid">

                <div class="summary-card">
                    <div class="summary-icon">📋</div>
                    <div class="summary-info">
                        <small>Total Seluruh Aktivitas</small>
                        <strong>{{ number_format($totalActivities ?? 0) }}</strong>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon">📅</div>
                    <div class="summary-info">
                        <small>Aktivitas Hari Ini</small>
                        <strong>{{ number_format($todayActivities ?? 0) }}</strong>
                    </div>
                </div>

            </div>

            <!-- FILTER -->
            <section class="card">
                <h2 class="card-title">Pencarian dan Filter Aktivitas</h2>

                <form action="{{ route('admin.audit-logs.index') }}"
                      method="GET"
                      class="filter-form"
                      id="filterForm">

                    <div class="form-group">
                        <label for="q">Cari Aktivitas</label>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Nama, aktivitas, deskripsi..."
                        >
                    </div>

                    <div class="form-group">
                        <label for="role">Role Pengguna</label>
                        <select name="role" id="role">
                            <option value="">Semua Role</option>

                            @foreach($roles as $role)
                                <option value="{{ $role }}"
                                    {{ request('role') == $role ? 'selected' : '' }}>
                                    {{ $role === 'user' ? 'Pengguna' : ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="modul">Modul</label>
                        <select name="modul" id="modul">
                            <option value="">Semua Modul</option>

                            @forelse($modules as $module)
                                <option value="{{ $module }}"
                                    {{ request('modul') == $module ? 'selected' : '' }}>
                                    {{ $module }}
                                </option>
                            @empty
                                <option value="" disabled>
                                    Belum ada modul untuk role ini
                                </option>
                            @endforelse
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal Eksekusi</label>
                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="{{ request('tanggal') }}"
                        >
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            🔍 Terapkan Filter
                        </button>

                        <a href="{{ route('admin.audit-logs.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </form>
            </section>

            <!-- TABLE -->
            <section class="card">
                <h2 class="card-title">Daftar Riwayat Aktivitas</h2>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pengguna</th>
                                <th>Aktivitas</th>
                                <th>Modul</th>
                                <th>Deskripsi</th>
                                <th>IP Address</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($logs as $index => $log)
                                <tr>
                                    <td>
                                        {{ $logs->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="user-name">
                                            {{ $log->nama_user ?? 'Pengguna tidak diketahui' }}
                                        </div>

                                        <div class="user-role">
                                            {{ $log->role === 'user' ? 'Pengguna' : ucfirst($log->role ?? '-') }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="activity">
                                            {{ $log->aktivitas ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="module">
                                            {{ $log->modul ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="description">
                                            {{ $log->deskripsi ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $log->ip_address ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $log->created_at
                                            ? $log->created_at->format('d/m/Y H:i')
                                            : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <strong>Belum Ada Data Aktivitas</strong>
                                            Tidak ditemukan aktivitas yang sesuai
                                            dengan pencarian atau filter.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $logs->links() }}
                </div>

            </section>

        </div>
    </main>
</div>

<script>
    // Ketika role berubah, kosongkan pilihan modul lama
    // lalu muat ulang daftar modul sesuai role yang dipilih.
    document.getElementById('role').addEventListener('change', function () {
        document.getElementById('modul').value = '';
        document.getElementById('filterForm').submit();
    });
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Charger - EVChargeHub</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f8f7;
            color: #163b35;
        }

        .layout { display: flex; min-height: 100vh; }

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

        .page-title { font-size: 21px; font-weight: bold; color: #123f37; }

        .admin-profile { display: flex; align-items: center; gap: 12px; }

        .notification, .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .notification { background: #e9faf4; }
        .profile-icon { background: #dff7ed; }

        .admin-name { font-size: 13px; font-weight: bold; color: #16483f; }

        .content { padding: 30px 32px 50px; }

        .breadcrumb { color: #718681; font-size: 13px; margin-bottom: 12px; }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
        }

        .heading h1 { font-size: 27px; color: #124d43; margin-bottom: 9px; }

        .heading p {
            color: #718681;
            font-size: 14px;
            line-height: 1.7;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 9px;
            padding: 11px 15px;
            font-size: 13px;
            font-family: inherit;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-primary { background: #10aa79; color: white; }
        .btn-primary:hover { background: #00896e; }
        .btn-secondary { background: #edf4f1; color: #315f57; }
        .btn-edit { background: #e1f8ef; color: #08785e; }
        .btn-delete { background: #fff0f0; color: #b42323; }

        .card {
            background: white;
            border: 1px solid #e4eeeb;
            border-radius: 17px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
        }

        .card h2 { font-size: 17px; color: #124d43; margin-bottom: 7px; }

        .card-description {
            color: #718681;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1.5fr 1.3fr auto auto;
            gap: 12px;
            align-items: end;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; min-width: 0; }

        label { font-size: 13px; font-weight: bold; color: #315f57; }

        input, select {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #d5e3de;
            border-radius: 9px;
            font-size: 13px;
            font-family: inherit;
            color: #163b35;
            background: white;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #10aa79;
            box-shadow: 0 0 0 3px rgba(16,170,121,.12);
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .alert-success { color: #126344; background: #e7fff3; border: 1px solid #bdebd9; }
        .alert-error { color: #a61b1b; background: #fff0f0; border: 1px solid #ffd6d6; }

        .table-wrapper { width: 100%; overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 760px; }

        thead { background: #f3faf7; }

        th {
            padding: 14px 12px;
            text-align: left;
            color: #50746a;
            font-weight: bold;
            border-bottom: 1px solid #e4eeeb;
            white-space: nowrap;
        }

        td { padding: 15px 12px; border-bottom: 1px solid #edf2f0; vertical-align: middle; }
        tbody tr:hover { background: #f9fcfb; }

        .charger-code { font-weight: bold; color: #124d43; }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-tersedia { color: #247447; background: #e4f8ec; }
        .status-digunakan { color: #205ca3; background: #e6f1ff; }
        .status-offline { color: #5e6865; background: #edf0ef; }
        .status-rusak { color: #b42323; background: #fff0f0; }

        .actions { display: flex; align-items: center; gap: 7px; }
        .actions .btn { padding: 8px 10px; }

        .empty-state { text-align: center; padding: 35px 15px; color: #718681; line-height: 1.7; }
        .empty-state strong { display: block; color: #315f57; margin-bottom: 5px; }
        .table-footer { margin-top: 16px; color: #718681; font-size: 12px; }

        @media (max-width: 1200px) {
            .filter-form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .content { padding-left: 24px; padding-right: 24px; }
        }

        @media (max-width: 800px) {
            .sidebar { width: 220px; }
            .main { margin-left: 220px; width: calc(100% - 220px); }
            .topbar { padding-left: 20px; padding-right: 20px; }
            .heading h1 { font-size: 24px; }
        }

        @media (max-width: 600px) {
            .layout { display: block; }
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main { margin-left: 0; width: 100%; }
            .topbar { padding: 15px 18px; }
            .content { padding: 20px 16px 35px; }
            .admin-name { display: none; }
            .heading { align-items: flex-start; flex-direction: column; }
            .filter-form { grid-template-columns: 1fr; }
            .card { padding: 18px; }
        }
    </style>
</head>
<body>
<div class="layout">

    @include('admin.partials.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="page-title">Kelola Charger</div>
            <div class="admin-profile">
                <div class="notification">🔔</div>
                <div class="profile-icon">👤</div>
                <div class="admin-name">
                    {{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin' }}
                </div>
            </div>
        </header>

        <section class="content">
            <div class="breadcrumb">Dashboard / Kelola Charger</div>

            <div class="heading">
                <div>
                    <h1>Kelola Charger</h1>
                    <p>Kelola data perangkat charger yang terdaftar di setiap lokasi charging station.</p>
                </div>
                <a href="{{ route('admin.chargers.create') }}" class="btn btn-primary">+ Tambah Charger</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card">
                <h2>Filter Charger</h2>
                <p class="card-description">Cari perangkat berdasarkan kode, lokasi, atau status charger.</p>

                <form action="{{ route('admin.chargers.index') }}" method="GET" class="filter-form">
                    <div class="form-group">
                        <label for="search">Kode Perangkat</label>
                        <input type="text" id="search" name="search"
                            value="{{ request('search') }}" placeholder="Cari kode charger...">
                    </div>

                    <div class="form-group">
                        <label for="location">Lokasi</label>
                        <select name="location" id="location">
                            <option value="">Semua Lokasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id_location }}"
                                    {{ request('location') == $location->id_location ? 'selected' : '' }}>
                                    {{ $location->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="">Semua Status</option>
                            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="digunakan" {{ request('status') == 'digunakan' ? 'selected' : '' }}>Digunakan</option>
                            <option value="offline" {{ request('status') == 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="rusak" {{ request('status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('admin.chargers.index') }}" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <div class="card">
                <h2>Daftar Charger</h2>
                <p class="card-description">Daftar perangkat charger yang tersimpan di dalam sistem.</p>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Perangkat</th>
                                <th>Lokasi</th>
                                <th>Tipe Konektor</th>
                                <th>Daya</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($chargers as $charger)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="charger-code">{{ $charger->kode_perangkat }}</td>
                                    <td>{{ $charger->location->nama_lokasi ?? 'Lokasi tidak tersedia' }}</td>
                                    <td>{{ $charger->tipe_konektor }}</td>
                                    <td>{{ $charger->daya_kw }} kW</td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'tersedia' => 'status-tersedia',
                                                'digunakan' => 'status-digunakan',
                                                'offline' => 'status-offline',
                                                'rusak' => 'status-rusak',
                                            ][$charger->status] ?? 'status-offline';
                                        @endphp
                                        <span class="status {{ $statusClass }}">
                                            {{ ucfirst($charger->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('admin.chargers.edit', $charger->id_charger) }}"
                                                class="btn btn-edit">Edit</a>

                                            <form action="{{ route('admin.chargers.destroy', $charger->id_charger) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus charger ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <strong>Belum ada data charger</strong>
                                            Data tidak ditemukan. Tambahkan charger baru atau ubah filter pencarian.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">Total data ditemukan: {{ $chargers->count() }} charger</div>
            </div>
        </section>
    </main>
</div>
</body>
</html>
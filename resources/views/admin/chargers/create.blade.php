<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Charger - EVChargeHub</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f8f7;
            color: #163b35;
        }

        .layout { display: flex; min-height: 100vh; }

@include('admin.partials.sidebar-styles')

        /* AREA KONTEN DAN NAVBAR */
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

        .admin-name {
            font-size: 13px;
            font-weight: bold;
            color: #16483f;
        }

        /* FORM TAMBAH CHARGER */
        .content { padding: 30px 32px 50px; }

        .breadcrumb {
            color: #718681;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .content-heading { margin-bottom: 24px; }

        .content-heading h1 {
            font-size: 27px;
            color: #124d43;
            margin-bottom: 9px;
        }

        .content-heading p {
            color: #718681;
            font-size: 14px;
            line-height: 1.7;
        }

        .card {
            background: white;
            border: 1px solid #e4eeeb;
            border-radius: 17px;
            padding: 26px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
            max-width: 950px;
        }

        .card h2 {
            font-size: 18px;
            color: #124d43;
            margin-bottom: 8px;
        }

        .card-description {
            color: #718681;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .full-width { grid-column: 1 / -1; }

        label {
            font-size: 13px;
            font-weight: bold;
            color: #315f57;
        }

        input, select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #d5e3de;
            border-radius: 9px;
            font-size: 14px;
            font-family: inherit;
            color: #163b35;
            background: white;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #10aa79;
            box-shadow: 0 0 0 3px rgba(16,170,121,.12);
        }

        .field-error {
            color: #c62828;
            font-size: 12px;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .alert-error {
            color: #a61b1b;
            background: #fff0f0;
            border: 1px solid #ffd6d6;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #e4eeeb;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 9px;
            padding: 12px 18px;
            font-size: 14px;
            font-family: inherit;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        .btn-primary { background: #10aa79; color: white; }
        .btn-primary:hover { background: #00896e; }
        .btn-secondary { background: #edf4f1; color: #315f57; }
        .btn-secondary:hover { background: #dfece7; }

        @media (max-width: 1200px) {
            .content { padding-left: 24px; padding-right: 24px; }
        }

        @media (max-width: 800px) {
            .sidebar { width: 220px; }
            .main { margin-left: 220px; width: calc(100% - 220px); }
            .topbar { padding-left: 20px; padding-right: 20px; }
            .content-heading h1 { font-size: 24px; }
        }

        @media (max-width: 600px) {
            .layout { display: block; }
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main { margin-left: 0; width: 100%; }
            .topbar { padding: 15px 18px; }
            .content { padding: 20px 16px 35px; }
            .admin-name { display: none; }
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: auto; }
            .card { padding: 20px; }
            .content-heading h1 { font-size: 23px; }
        }
    </style>
</head>
<body>
<div class="layout">

    @include('admin.partials.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="page-title">Tambah Charger</div>

            <div class="admin-profile">
                <div class="notification">🔔</div>
                <div class="profile-icon">👤</div>
                <div class="admin-name">
                    {{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin' }}
                </div>
            </div>
        </header>

        <section class="content">
            <div class="breadcrumb">Dashboard / Kelola Charger / Tambah Charger</div>

            <div class="content-heading">
                <h1>Tambah Charger</h1>
                <p>Tambahkan perangkat charger baru dan lengkapi informasi sesuai data yang tersedia.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <h2>Informasi Charger</h2>
                <p class="card-description">Isi seluruh kolom yang wajib diisi sebelum menyimpan data.</p>

                <form action="{{ route('admin.chargers.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="id_location">Lokasi Charging Station</label>
                            <select name="id_location" id="id_location" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id_location }}"
                                        {{ old('id_location') == $location->id_location ? 'selected' : '' }}>
                                        {{ $location->nama_lokasi }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_location')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="kode_perangkat">Kode Perangkat</label>
                            <input type="text" name="kode_perangkat" id="kode_perangkat"
                                value="{{ old('kode_perangkat') }}"
                                placeholder="Contoh: CHG-001" maxlength="50" required>
                            @error('kode_perangkat')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tipe_konektor">Tipe Konektor</label>
                            <input type="text" name="tipe_konektor" id="tipe_konektor"
                                value="{{ old('tipe_konektor') }}"
                                placeholder="Contoh: Type 2" maxlength="50" required>
                            @error('tipe_konektor')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="daya_kw">Daya Charger (kW)</label>
                            <input type="number" name="daya_kw" id="daya_kw"
                                value="{{ old('daya_kw') }}"
                                placeholder="Contoh: 22" min="0.01" step="0.01" required>
                            @error('daya_kw')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status Charger</label>
                            <select name="status" id="status" required>
                                <option value="tersedia" {{ old('status', 'tersedia') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="digunakan" {{ old('status') == 'digunakan' ? 'selected' : '' }}>Digunakan</option>
                                <option value="offline" {{ old('status') == 'offline' ? 'selected' : '' }}>Offline</option>
                                <option value="rusak" {{ old('status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                            @error('status')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('admin.chargers.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Charger</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</body>
</html>
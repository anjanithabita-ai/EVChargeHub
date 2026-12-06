<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Charger - EVChargeHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7f7;
            color: #263238;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 285px;
            min-height: 100vh;
            background: linear-gradient(
                180deg,
                #006b59 0%,
                #005747 55%,
                #00453b 100%
            );
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
        }

        .sidebar-header {
            height: 110px;
            display: flex;
            align-items: center;
            padding: 25px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .logo-circle {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #006b59;
            font-weight: bold;
            font-size: 18px;
            flex-shrink: 0;
        }

        .logo-text h2 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .logo-text p {
            font-size: 11px;
            opacity: 0.85;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 25px 24px 10px;
            color: rgba(255,255,255,0.6);
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 22px;
            margin: 4px 12px;
            border-radius: 9px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
            font-family: Arial, Helvetica, sans-serif;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.10);
        }

        .menu-item.active {
            background: rgba(255,255,255,0.16);
            font-weight: bold;
        }

        /* Dropdown menu Charging */
        .menu-group { margin: 4px 12px; }
        .menu-group > summary { list-style: none; cursor: pointer; }
        .menu-group > summary::-webkit-details-marker { display: none; }
        .menu-group > summary.menu-item { margin: 0; width: 100%; box-sizing: border-box; }
        .menu-group > summary .menu-chevron { margin-left: auto; font-size: 12px; transition: transform .2s ease; }
        .menu-group[open] > summary .menu-chevron { transform: rotate(180deg); }
        .menu-group .submenu { margin: 4px 0 8px 42px; padding-left: 12px; border-left: 1px solid rgba(255,255,255,.28); }
        .menu-group .submenu-item { display: block; padding: 10px 12px; margin: 2px 0; border-radius: 7px; color: rgba(255,255,255,.88); text-decoration: none; font-size: 13px; transition: background .2s ease; }
        .menu-group .submenu-item:hover, .menu-group .submenu-item.active { background: rgba(255,255,255,.13); color: #fff; }

        .menu-icon {
            width: 30px;
            min-width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-icon svg {
            width: 21px;
            height: 21px;
            stroke: white;
        }

        /* MAIN */
        .main {
            margin-left: 285px;
            width: calc(100% - 285px);
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            min-height: 84px;
            background: white;
            border-bottom: 1px solid #e5e9e8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 32px;
            gap: 20px;
        }

        .topbar-title h1 {
            font-size: 22px;
            color: #263b36;
            margin-bottom: 4px;
        }

        .topbar-title p {
            font-size: 13px;
            color: #82908c;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #006b59;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-info strong {
            display: block;
            font-size: 14px;
            color: #263b36;
        }

        .user-info span {
            font-size: 12px;
            color: #82908c;
        }

        /* CONTENT */
        .content {
            padding: 30px 32px 50px;
        }

        .card {
            max-width: 780px;
            background: white;
            border-radius: 14px;
            border: 1px solid #e5e9e8;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #edf0ef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .card-header h3 {
            font-size: 17px;
            color: #263b36;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 12px;
            color: #82908c;
        }

        .card-body {
            padding: 24px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert-error ul {
            margin: 6px 0 0 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: bold;
            color: #263b36;
        }

        .required {
            color: #c43e3e;
        }

        input, select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #d5dfdc;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #263b36;
            background: #fff;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        input:focus, select:focus {
            border-color: #006b59;
            box-shadow: 0 0 0 3px rgba(0, 107, 89, 0.12);
        }

        .field-hint {
            font-size: 12px;
            color: #82908c;
        }

        .error-text {
            color: #c43e3e;
            font-size: 12px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            font-family: inherit;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }

        .btn-primary {
            background: #006b59;
            color: white;
        }

        .btn-primary:hover {
            background: #004f42;
        }

        .btn-secondary {
            background: #eef2f1;
            color: #42514d;
        }

        .btn-secondary:hover {
            background: #e1e8e6;
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 70px;
            }

            .sidebar-header {
                justify-content: center;
                padding: 20px 5px;
            }

            .logo-text,
            .menu-title,
            .menu-item .menu-label {
                display: none;
            }

            .menu-item {
                justify-content: center;
                padding: 10px 5px;
                margin: 5px;
            }

            .main {
                margin-left: 70px;
                width: calc(100% - 70px);
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-circle">EV</div>
            <div class="logo-text">
                <h2>EVChargeHub</h2>
                <p>Charge Today, Greener Tomorrow</p>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('operator.dashboard') }}" class="menu-item">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M3 10.5L12 3l9 7.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 9.5V21h14V9.5" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M9 21v-7h6v7" stroke-width="2"/>
                </svg>
            </span>
            <span class="menu-label">Dashboard</span>
        </a>

        <div class="menu-title">OPERASIONAL</div>

        <a href="{{ route('operator.stations') }}" class="menu-item">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 21s7-6.1 7-12A7 7 0 0 0 5 9c0 5.9 7 12 7 12z" stroke-width="2"/>
                    <circle cx="12" cy="9" r="2.5" stroke-width="2"/>
                </svg>
            </span>
            <span class="menu-label">Charging Station</span>
        </a>

        <details class="menu-group" open>
            <summary class="menu-item active">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="menu-label">Charging</span>
                <span class="menu-chevron">⌄</span>
            </summary>
            <div class="submenu">
                <a href="{{ route('operator.chargers') }}" class="submenu-item active">
                    Data Charger
                </a>
                <a href="{{ route('operator.charger-status') }}" class="submenu-item">
                    Monitoring Charging
                </a>
            </div>
        </details>

        <a href="{{ route('operator.sessions') }}" class="menu-item">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M6 3h12v18H6z" stroke-width="2"/>
                    <path d="M9 7h6M9 11h6M9 15h4" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="menu-label">Sesi Charging</span>
        </a>

        <a href="{{ route('operator.history') }}" class="menu-item">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="8" stroke-width="2"/>
                    <path d="M12 7v5l3 2" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="menu-label">Riwayat Charging</span>
        </a>

        <a href="{{ route('operator.charger-reports.index') }}" class="menu-item">
            <span class="menu-icon">🔧</span>
            <span class="menu-label">Laporan Kerusakan</span>
        </a>

        <div class="menu-title">LAPORAN</div>

        <a href="{{ route('operator.report') }}" class="menu-item">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 19V5M4 19h17" stroke-width="2" stroke-linecap="round"/>
                    <path d="M7 15l4-4 3 2 5-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="menu-label">Laporan</span>
        </a>

        <div class="menu-title">AKUN</div>

        <a href="{{ route('operator.profile') }}" class="menu-item">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="8" r="4" stroke-width="2"/>
                    <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="menu-label">Profil</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="menu-item"
                style="border:none;background:none;width:calc(100% - 24px);cursor:pointer;text-align:left;">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M10 17l5-5-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M15 12H3" stroke-width="2" stroke-linecap="round"/>
                        <path d="M21 3v18" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="menu-label">Logout</span>
            </button>
        </form>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-title">
                <h1>Tambah Data Charger</h1>
                <p>Tambahkan unit charger baru ke charging station</p>
            </div>

            <div class="profile">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'O', 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ auth()->user()->nama ?? 'Operator' }}</strong>
                    <span>Operator</span>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <section class="content">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Form Tambah Charger</h3>
                        <p>Lengkapi informasi perangkat charger yang akan didaftarkan.</p>
                    </div>

                    <a href="{{ route('operator.chargers') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert-error">
                            <strong>Periksa kembali input Anda:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($locations->isEmpty())
                        <div class="alert-error">
                            Belum ada Charging Station yang terdaftar. Silakan tambahkan Charging Station terlebih dahulu sebelum menambahkan charger.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('operator.chargers.store') }}">
                        @csrf

                        <div class="form-grid">
                            <div class="form-group full">
                                <label for="id_location">
                                    Charging Station <span class="required">*</span>
                                </label>
                                <select id="id_location" name="id_location" required>
                                    <option value="">-- Pilih Charging Station --</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id_location }}" @selected((string) old('id_location') === (string) $location->id_location)>
                                            {{ $location->nama_lokasi }} ({{ ucfirst($location->status ?? 'aktif') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_location')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="kode_perangkat">
                                    Kode Perangkat <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="kode_perangkat"
                                    name="kode_perangkat"
                                    value="{{ old('kode_perangkat') }}"
                                    maxlength="50"
                                    placeholder="Contoh: CHG-YOG-01"
                                    required
                                >
                                <span class="field-hint">Harus unik, maksimal 50 karakter.</span>
                                @error('kode_perangkat')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tipe_konektor">
                                    Tipe Konektor <span class="required">*</span>
                                </label>
                                <select id="tipe_konektor" name="tipe_konektor" required>
                                    <option value="">-- Pilih Tipe Konektor --</option>
                                    @foreach(['CCS2', 'CHAdeMO', 'Type 2', 'GB/T'] as $connector)
                                        <option value="{{ $connector }}" @selected(old('tipe_konektor') === $connector)>
                                            {{ $connector }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tipe_konektor')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="daya_kw">
                                    Daya (kW) <span class="required">*</span>
                                </label>
                                <input
                                    type="number"
                                    id="daya_kw"
                                    name="daya_kw"
                                    value="{{ old('daya_kw') }}"
                                    step="0.01"
                                    min="0.01"
                                    max="9999.99"
                                    placeholder="Contoh: 50"
                                    required
                                >
                                @error('daya_kw')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">
                                    Status Awal <span class="required">*</span>
                                </label>
                                <select id="status" name="status" required>
                                    @foreach(['tersedia' => 'Tersedia', 'offline' => 'Offline', 'rusak' => 'Rusak'] as $statusValue => $statusLabel)
                                        <option value="{{ $statusValue }}" @selected(old('status', 'tersedia') === $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" {{ $locations->isEmpty() ? 'disabled' : '' }}>
                                Simpan Charger
                            </button>

                            <a href="{{ route('operator.chargers') }}" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Operator - EVChargeHub</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        /* Sidebar gunakan kode sidebar dari halaman Kelola Charger */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #00695c;
            color: white;
            padding: 24px 16px;
        }

        .sidebar h2 {
            font-size: 21px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: white;
            padding: 13px 14px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.18);
        }

        .main-content {
            margin-left: 250px;
            padding: 32px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 9px;
        }

        .page-header p {
            color: #607d8b;
            line-height: 1.5;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .summary-card p {
            color: #607d8b;
            margin-bottom: 10px;
        }

        .summary-card h2 {
            font-size: 28px;
            color: #00695c;
        }

        .operator-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .operator-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            border: 1px solid #e4ece9;
        }

        .operator-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e0f2f1;
            border-radius: 12px;
            font-size: 25px;
            margin-bottom: 16px;
        }

        .operator-card h3 {
            font-size: 18px;
            margin-bottom: 9px;
        }

        .location {
            color: #607d8b;
            font-size: 14px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 13px 0;
            border-top: 1px solid #edf1f0;
            border-bottom: 1px solid #edf1f0;
            margin-bottom: 18px;
        }

        .status-badge {
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-active {
            color: #137547;
            background: #e1f5e8;
        }

        .status-inactive {
            color: #b42318;
            background: #feeceb;
        }

        .toggle-button {
            width: 100%;
            border: none;
            border-radius: 8px;
            padding: 12px;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-disable {
            background: #d97706;
        }

        .btn-enable {
            background: #008577;
        }

        .toggle-button:hover {
            opacity: .88;
        }

        .alert-success {
            padding: 14px 18px;
            margin-bottom: 22px;
            background: #e1f5e8;
            color: #137547;
            border-radius: 8px;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 12px;
            color: #607d8b;
        }

        @media (max-width: 1100px) {
            .operator-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                width: 190px;
            }

            .main-content {
                margin-left: 190px;
                padding: 20px;
            }

            .summary,
            .operator-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>⚡ EVChargeHub</h2>

        <!-- Sesuaikan dengan link menu di sidebar dashboard sebelumnya -->
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.chargers.index') }}">Kelola Charger</a>
        <a href="{{ route('admin.operators.index') }}" class="active">
            Kelola Operator
        </a>

        <!-- Pertahankan form logout dari sidebar dashboard sebelumnya -->
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Kelola Operator</h1>
            <p>Kelola status operasional operator charging EVChargeHub.</p>
        </div>

        @if (session('success'))
            <div class="alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <section class="summary">
            <div class="summary-card">
                <p>Total Operator</p>
                <h2>{{ $operators->count() }}</h2>
            </div>

            <div class="summary-card">
                <p>Beroperasi</p>
                <h2>{{ $operators->where('status', 'aktif')->count() }}</h2>
            </div>

            <div class="summary-card">
                <p>Berhenti</p>
                <h2>{{ $operators->where('status', 'nonaktif')->count() }}</h2>
            </div>
        </section>

        <section class="operator-grid">
            @forelse ($operators as $operator)
                <article class="operator-card">
                    <div class="operator-icon">⚡</div>

                    <h3>{{ $operator->nama_operator }}</h3>

                    <p class="location">
                        📍
                        {{ $operator->location
                            ? ($operator->location->nama_lokasi
                                ?? $operator->location->nama_location
                                ?? 'Lokasi tersedia')
                            : 'Lokasi belum tersedia' }}
                    </p>

                    <div class="status-row">
                        <span>Status Operator</span>

                        @if ($operator->status === 'aktif')
                            <span class="status-badge status-active">
                                ● Beroperasi
                            </span>
                        @else
                            <span class="status-badge status-inactive">
                                ● Berhenti
                            </span>
                        @endif
                    </div>

                    <form
                        action="{{ route('admin.operators.toggle', $operator->id_operator) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin mengubah status operator ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        @if ($operator->status === 'aktif')
                            <button type="submit"
                                class="toggle-button btn-disable">
                                Nonaktifkan Operator
                            </button>
                        @else
                            <button type="submit"
                                class="toggle-button btn-enable">
                                Aktifkan Operator
                            </button>
                        @endif
                    </form>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Belum Ada Operator</h3>
                    <p>Data operator belum tersedia di database.</p>
                </div>
            @endforelse
        </section>
    </main>

</body>
</html>

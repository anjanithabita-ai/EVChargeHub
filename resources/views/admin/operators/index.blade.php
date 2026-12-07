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
            background: #f4f8f7;
            color: #163b35;
        }

@include('admin.partials.sidebar-styles')

        /* MAIN CONTENT */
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

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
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

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 9px;
            color: #123f37;
        }

        .page-header p {
            color: #607d8b;
            line-height: 1.5;
            font-size: 14px;
        }

        /* ALERT */
        .alert-success {
            padding: 14px 18px;
            margin-bottom: 22px;
            background: #e1f5e8;
            color: #137547;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-error {
            padding: 14px 18px;
            margin-bottom: 22px;
            background: #feeceb;
            color: #b42318;
            border-radius: 8px;
            font-size: 14px;
        }

        /* SUMMARY */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            border: 1px solid #e4eeeb;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
        }

        .summary-card p {
            color: #607d8b;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .summary-card h2 {
            font-size: 28px;
            color: #00896e;
        }

        /* OPERATOR CARD */
        .operator-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .operator-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(0,0,0,.04);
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
            color: #16483f;
        }

        .operator-username {
            font-size: 12px;
            color: #008577;
            margin-bottom: 9px;
        }

        .operator-email {
            font-size: 13px;
            color: #78909c;
            margin-bottom: 10px;
            word-break: break-word;
        }

        .operator-phone {
            color: #607d8b;
            font-size: 13px;
            margin-bottom: 16px;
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
            font-size: 14px;
        }

        .status-badge {
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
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
            transition: .2s;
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

        /* EMPTY STATE */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px 25px;
            background: white;
            border-radius: 14px;
            border: 1px solid #e4eeeb;
            color: #607d8b;
        }

        .empty-icon {
            font-size: 38px;
            margin-bottom: 14px;
        }

        .empty-state h3 {
            margin-bottom: 8px;
            color: #16483f;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .operator-grid {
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

            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content {
                padding-left: 24px;
                padding-right: 24px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .summary,
            .operator-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 15px 18px;
            }

            .content {
                padding: 20px 16px 35px;
            }

            .admin-name {
                display: none;
            }
        }
    </style>
</head>

<body>

    @include('admin.partials.sidebar')


    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">

            <div class="page-title">
                Kelola Operator
            </div>

            <div class="admin-profile">
                <div class="profile-icon">👤</div>

                <div class="admin-name">
                    {{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin EVChargeHub' }}
                </div>
            </div>

        </header>


        <div class="content">

            <!-- PAGE HEADER -->
            <div class="page-header">

                <h1>Kelola Operator</h1>

                <p>
                    Kelola status operasional operator charging EVChargeHub.
                </p>

            </div>


            <!-- PESAN SUKSES -->
            @if (session('success'))
                <div class="alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif


            <!-- PESAN ERROR -->
            @if (session('error'))
                <div class="alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif


            <!-- VALIDATION ERROR -->
            @if ($errors->any())
                <div class="alert-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif


            <!-- RINGKASAN OPERATOR -->
            <section class="summary">

                <div class="summary-card">
                    <p>Total Operator</p>
                    <h2>{{ number_format($totalOperator, 0, ',', '.') }}</h2>
                </div>

                <div class="summary-card">
                    <p>Beroperasi</p>
                    <h2>{{ number_format($totalAktif, 0, ',', '.') }}</h2>
                </div>

                <div class="summary-card">
                    <p>Berhenti</p>
                    <h2>{{ number_format($totalNonaktif, 0, ',', '.') }}</h2>
                </div>

            </section>


            <!-- DAFTAR OPERATOR -->
            <section class="operator-grid">

                @forelse ($operators as $operator)

                    <article class="operator-card">

                        <div class="operator-icon">⚡</div>

                        <h3>
                            {{ $operator->nama }}
                        </h3>

                        <p class="operator-username">
                            Username: {{ $operator->username ?? '-' }}
                        </p>

                        <p class="operator-email">
                            ✉ {{ $operator->email ?? '-' }}
                        </p>

                        <p class="operator-phone">
                            ☎ {{ $operator->nomor_telepon ?? 'Nomor telepon belum tersedia' }}
                        </p>


                        <!-- STATUS OPERATOR -->
                        <div class="status-row">

                            <span>Status Operator</span>

                            @if ($operator->status_akun === 'aktif')

                                <span class="status-badge status-active">
                                    ● Beroperasi
                                </span>

                            @else

                                <span class="status-badge status-inactive">
                                    ● Berhenti
                                </span>

                            @endif

                        </div>


                        <!-- TOMBOL AKTIF / NONAKTIF -->
                        <form
                            action="{{ route('admin.operators.toggle', $operator->id_user) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin mengubah status operator ini?')"
                        >

                            @csrf
                            @method('PATCH')

                            @if ($operator->status_akun === 'aktif')

                                <button
                                    type="submit"
                                    class="toggle-button btn-disable"
                                >
                                    Nonaktifkan Operator
                                </button>

                            @else

                                <button
                                    type="submit"
                                    class="toggle-button btn-enable"
                                >
                                    Aktifkan Operator
                                </button>

                            @endif

                        </form>

                    </article>

                @empty

                    <div class="empty-state">

                        <div class="empty-icon">📋</div>

                        <h3>Belum Ada Operator</h3>

                        <p>
                            Belum ditemukan pengguna dengan role operator
                            di database EVChargeHub.
                        </p>

                    </div>

                @endforelse

            </section>

        </div>

    </main>

</body>
</html>

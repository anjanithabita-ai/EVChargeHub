<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Charging Station - EVChargeHub</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            margin: 0;
        }

        .back {
            text-decoration: none;
            background: #6c757d;
            color: white;
            padding: 10px 16px;
            border-radius: 7px;
        }

        .search-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .form-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input,
        select {
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        input {
            flex: 1;
            min-width: 250px;
        }

        button {
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            background: #198754;
            color: white;
            cursor: pointer;
        }

        .reset {
            padding: 11px 18px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .station-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.07);
        }

        .station-card h3 {
            margin-top: 0;
        }

        .info {
            margin: 8px 0;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 13px;
            background: #e9ecef;
        }

        .charger-info {
            margin-top: 15px;
        }

        .btn-detail {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #0d6efd;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
        }

        .charger-summary {
            margin-top: 15px;
            padding: 15px;
            background: #f8faf9;
            border-radius: 9px;
            border: 1px solid #e5e9e8;
        }

        .charger-summary-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #263b36;
        }

        .charger-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 8px 0;
            font-size: 13px;
        }

        .charger-summary-row strong {
            color: #263b36;
        }

        .station-warning {
            margin-top: 12px;
            padding: 12px;
            background: #fff1f1;
            color: #b42318;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
        }

        .station-available {
            margin-top: 12px;
            padding: 12px;
            background: #eaf8ef;
            color: #16803d;
            border-radius: 8px;
            font-size: 13px;
        }

        .station-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .station-status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .station-status-unavailable {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-detail-disabled {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            border-radius: 7px;
            background: #e5e7eb;
            color: #6b7280;
            font-size: 13px;
            font-weight: bold;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .header {
                gap: 10px;
            }

            .charger-summary-row {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Charging Station</h2>

        <a href="{{ route('user.dashboard') }}" class="back">
            Kembali
        </a>
    </div>

    {{-- Pencarian dan Filter --}}
    <div class="search-box">

        <form method="GET" action="{{ route('stations.index') }}">

            <div class="form-row">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama atau alamat station..."
                >

                <select name="status">
                    <option value="">Semua Status</option>

                    <option value="aktif"
                        {{ request('status') == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="tutup"
                        {{ request('status') == 'tutup' ? 'selected' : '' }}>
                        Tutup
                    </option>

                    <option value="maintenance"
                        {{ request('status') == 'maintenance' ? 'selected' : '' }}>
                        Maintenance
                    </option>
                </select>

                <select name="tipe_konektor">
                    <option value="">Semua Konektor</option>

                    <option value="CCS2"
                        {{ request('tipe_konektor') == 'CCS2' ? 'selected' : '' }}>
                        CCS2
                    </option>

                    <option value="CHAdeMO"
                        {{ request('tipe_konektor') == 'CHAdeMO' ? 'selected' : '' }}>
                        CHAdeMO
                    </option>

                    <option value="Type 2"
                        {{ request('tipe_konektor') == 'Type 2' ? 'selected' : '' }}>
                        Type 2
                    </option>

                    <option value="GB/T"
                        {{ request('tipe_konektor') == 'GB/T' ? 'selected' : '' }}>
                        GB/T
                    </option>
                </select>

                <button type="submit">
                    Cari / Filter
                </button>

                <a href="{{ route('stations.index') }}" class="reset">
                    Reset
                </a>

            </div>

        </form>

    </div>

    {{-- Daftar Station --}}
    @forelse($locations as $location)

        @php
            $total = $location->chargers->count();

            $tersedia = $location->chargers
                ->where('status', 'tersedia')->count();

            $digunakan = $location->chargers
                ->where('status', 'digunakan')->count();

            $rusak = $location->chargers
                ->where('status', 'rusak')->count();

            $offline = $location->chargers
                ->where('status', 'offline')->count();
        @endphp

        <div class="station-card">

            <h3>{{ $location->nama_station }}</h3>

            <div class="info">
                <strong>Alamat:</strong>
                {{ $location->alamat ?? '-' }}
            </div>

            <div class="info">
                <strong>Status Station:</strong>

                @if($location->status !== 'aktif')
                    <span class="station-status station-status-unavailable">
                        {{ ucfirst($location->status ?? 'Tidak diketahui') }}
                    </span>

                @elseif($tersedia > 0)
                    <span class="station-status station-status-active">
                        Aktif
                    </span>

                @else
                    <span class="station-status station-status-unavailable">
                        Tidak dapat digunakan
                    </span>
                @endif
            </div>

            {{-- Ringkasan Kondisi Charger --}}
            <div class="charger-summary">

                <div class="charger-summary-title">
                    Kondisi Charger
                </div>

                <div class="charger-summary-row">
                    <span>🟢 Charger Tersedia</span>
                    <strong>{{ $tersedia }} charger</strong>
                </div>

                <div class="charger-summary-row">
                    <span>🟡 Sedang Digunakan</span>
                    <strong>{{ $digunakan }} charger</strong>
                </div>

                <div class="charger-summary-row">
                    <span>🔴 Charger Rusak</span>
                    <strong>{{ $rusak }} charger</strong>
                </div>

                <div class="charger-summary-row">
                    <span>⚪ Charger Offline</span>
                    <strong>{{ $offline }} charger</strong>
                </div>

                <div class="charger-summary-row">
                    <strong>Total Charger</strong>
                    <strong>{{ $total }} charger</strong>
                </div>

                {{-- Informasi Ketersediaan --}}
                @if($location->status !== 'aktif')

                    <div class="station-warning">
                        <strong>Station tidak dapat digunakan.</strong>
                        <div>
                            Status station saat ini:
                            {{ ucfirst($location->status ?? 'Tidak diketahui') }}.
                        </div>
                    </div>

                @elseif($tersedia == 0)

                    <div class="station-warning">
                        <strong>Charger tidak tersedia.</strong>
                        <div>
                            Saat ini tidak ada charger yang bisa digunakan.
                            Silakan pilih station lainnya.
                        </div>
                    </div>

                @elseif($rusak > 0 || $offline > 0)

                    <div class="station-available">
                        Beberapa charger tidak dapat digunakan.
                        Masih ada {{ $tersedia }} charger yang tersedia.
                    </div>

                @else

                    <div class="station-available">
                        Charger tersedia dan dapat digunakan.
                    </div>

                @endif

            </div>

            {{-- Tombol Detail --}}
            @if($location->status === 'aktif' && $tersedia > 0)

                <a
                    href="{{ route('stations.show', $location->id_location) }}"
                    class="btn-detail"
                >
                    Lihat Detail
                </a>

            @else

                <span class="btn-detail-disabled">
                    Charger Tidak Tersedia
                </span>

            @endif

        </div>

    @empty

        <div class="empty">
            <h3>Charging Station tidak ditemukan</h3>
            <p>Coba ubah kata pencarian atau filter.</p>
        </div>

    @endforelse

</div>

</body>
</html>

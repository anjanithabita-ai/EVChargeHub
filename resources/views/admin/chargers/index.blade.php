@extends('layouts.admin')

@section('title', 'Kelola Data Charger')
@section('page-title', 'Kelola Data Charger')
@section('page-subtitle', 'Kelola dan pantau seluruh perangkat charger yang terhubung ke charging station')

@push('styles')
<style>
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 8px;
        height: 38px;
        padding: 0 15px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-primary,
    .btn-add {
        background: #006b59;
        color: white;
    }

    .btn-primary:hover,
    .btn-add:hover {
        background: #005244;
    }

    .btn-light {
        background: white;
        color: #36534d;
        border: 1px solid #d5dfdc;
    }

    .btn-light:hover {
        background: #f0f8f5;
        border-color: #006b59;
    }

    .filter-form {
        display: grid;
        grid-template-columns: minmax(160px, 2fr) minmax(140px, 1fr) minmax(130px, 1fr) auto;
        gap: 12px;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .form-group label {
        font-size: 11px;
        font-weight: bold;
        color: #52645e;
        text-transform: uppercase;
    }

    .form-control {
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1px solid #d5dfdc;
        border-radius: 8px;
        font-size: 13px;
        outline: none;
        background: white;
        color: #263b36;
    }

    .form-control:focus {
        border-color: #006b59;
        box-shadow: 0 0 0 3px rgba(0, 107, 89, 0.12);
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .charger-code {
        font-weight: bold;
        color: #006b59;
    }

    .station-name {
        font-weight: bold;
        color: #263b36;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }

    .status-tersedia { background: #e8f7ef; color: #16865d; }
    .status-tersedia .status-dot { background: #16865d; }
    .status-digunakan { background: #fff4df; color: #d17b00; }
    .status-digunakan .status-dot { background: #d17b00; }
    .status-offline { background: #eef1f2; color: #66727a; }
    .status-offline .status-dot { background: #66727a; }
    .status-rusak { background: #fdecec; color: #c43e3e; }
    .status-rusak .status-dot { background: #c43e3e; }

    @media (max-width: 1000px) {
        .filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .filter-form {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Cari dan Filter Charger</h3>
                <p>Saring perangkat charger berdasarkan kode, station, atau status.</p>
            </div>
            <a href="{{ route('admin.charger-status.index') }}" class="btn btn-add">
                Monitor &amp; Ubah Status Charger
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.chargers.index') }}" method="GET" class="filter-form">
                <div class="form-group">
                    <label for="search">Cari Charger</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        placeholder="Cari berdasarkan kode charger..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="form-group">
                    <label for="location">Charging Station</label>
                    <select id="location" name="location" class="form-control">
                        <option value="">Semua Station</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id_location }}" {{ request('location') == $location->id_location ? 'selected' : '' }}>
                                {{ $location->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status Charger</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="digunakan" {{ request('status') == 'digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="offline" {{ request('status') == 'offline' ? 'selected' : '' }}>Offline</option>
                        <option value="rusak" {{ request('status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.chargers.index') }}" class="btn btn-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Charger</h3>
                <p>Menampilkan {{ $chargers->count() }} perangkat charger.</p>
            </div>
        </div>

        <div class="table-wrapper">
            @if($chargers->count() > 0)
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Charger</th>
                            <th>Charging Station</th>
                            <th>Tipe Konektor</th>
                            <th>Daya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($chargers as $index => $charger)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="charger-code">{{ $charger->kode_perangkat }}</span></td>
                                <td><span class="station-name">{{ $charger->location->nama_lokasi ?? 'Tidak diketahui' }}</span></td>
                                <td>{{ $charger->tipe_konektor }}</td>
                                <td>{{ $charger->daya_kw }} kW</td>
                                <td>
                                    @php
                                        $statusClass = match ($charger->status) {
                                            'tersedia' => 'status-tersedia',
                                            'digunakan' => 'status-digunakan',
                                            'offline' => 'status-offline',
                                            'rusak' => 'status-rusak',
                                            default => 'status-offline',
                                        };
                                    @endphp
                                    <span class="status {{ $statusClass }}">
                                        <span class="status-dot"></span>
                                        {{ ucfirst($charger->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.charger-status.index', ['search' => $charger->kode_perangkat]) }}" class="btn-secondary-ev" style="height:32px;padding:0 10px;font-size:12px;">
                                        Kelola Status
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="text-align:center;padding:42px 20px;color:#82908c;">
                    <div style="font-size:36px;margin-bottom:10px;">🔌</div>
                    <strong style="display:block;color:#263b36;margin-bottom:6px;">Belum Ada Charger</strong>
                    <p style="font-size:13px;">Data charger belum tersedia atau tidak sesuai dengan filter pencarian.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

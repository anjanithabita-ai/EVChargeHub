@extends('layouts.admin')

@section('title', 'Kelola Status Station')
@section('page-title', 'Kelola Status Station')
@section('page-subtitle', 'Pantau dan ubah status operasional setiap charging station')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="welcome">
        <h2>Kelola Status Operational Station</h2>
        <p>Aktifkan, tutup sementara, atau atur status maintenance pada setiap lokasi charging station dengan cepat.</p>
    </div>

    <div class="stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Station Aktif</span>
                <div class="stat-icon">✓</div>
            </div>
            <div class="stat-number">{{ number_format($totalAktif) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Maintenance</span>
                <div class="stat-icon">🔧</div>
            </div>
            <div class="stat-number">{{ number_format($totalMaintenance) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tutup</span>
                <div class="stat-icon">✕</div>
            </div>
            <div class="stat-number">{{ number_format($totalTutup) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Status Charging Station</h3>
                <p>Menampilkan {{ $stations->total() }} lokasi station.</p>
            </div>
            <a href="{{ route('admin.stations.index') }}" class="btn-secondary-ev">Kelola Data Station</a>
        </div>

        <form method="GET" action="{{ route('admin.station-status.index') }}" class="filter-bar-ev">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau alamat station..." style="min-width: 240px;">
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['aktif' => 'Aktif', 'maintenance' => 'Maintenance', 'tutup' => 'Tutup'] as $val => $label)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary-ev">Terapkan</button>
            <a href="{{ route('admin.station-status.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Station</th>
                        <th>Alamat</th>
                        <th>Jumlah Charger</th>
                        <th>Status Saat Ini</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stations as $station)
                        @php
                            $badgeClass = match($station->status) {
                                'aktif' => 'badge-green',
                                'maintenance' => 'badge-amber',
                                'tutup' => 'badge-red',
                                default => 'badge-gray',
                            };
                        @endphp
                        <tr>
                            <td>{{ $stations->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $station->nama_lokasi }}</strong></td>
                            <td>{{ $station->alamat ?? '-' }}</td>
                            <td>{{ $station->chargers_count }} unit</td>
                            <td><span class="badge-ev {{ $badgeClass }}">{{ ucfirst($station->status) }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.stations.status', $station->id_location) }}" style="display:flex;gap:8px;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" style="height:34px;padding:0 10px;border:1px solid #d5dfdc;border-radius:7px;background:#fff;">
                                        @foreach(['aktif' => 'Aktif', 'maintenance' => 'Maintenance', 'tutup' => 'Tutup'] as $val => $label)
                                            <option value="{{ $val }}" @selected($station->status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-primary-ev" style="height:34px;padding:0 12px;">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:34px;color:#82908c;">Belum ada data station.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stations->hasPages())
            <div class="pagination-box">
                {{ $stations->links() }}
            </div>
        @endif
    </div>
@endsection

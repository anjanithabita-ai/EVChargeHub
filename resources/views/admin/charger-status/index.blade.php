@extends('layouts.admin')

@section('title', 'Monitor Status Charger')
@section('page-title', 'Monitor Status Charger')
@section('page-subtitle', 'Pantau dan kelola status perangkat charger secara langsung')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="welcome">
        <h2>Monitoring Status Charger</h2>
        <p>Pantau kondisi seluruh unit charger pada setiap charging station dan perbarui status operasionalnya bila diperlukan.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tersedia</span>
                <div class="stat-icon">✓</div>
            </div>
            <div class="stat-number">{{ number_format($totalTersedia) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Digunakan</span>
                <div class="stat-icon">⚡</div>
            </div>
            <div class="stat-number">{{ number_format($totalDigunakan) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Offline</span>
                <div class="stat-icon">•</div>
            </div>
            <div class="stat-number">{{ number_format($totalOffline) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Rusak</span>
                <div class="stat-icon">!</div>
            </div>
            <div class="stat-number">{{ number_format($totalRusak) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Status Charger</h3>
                <p>Menampilkan {{ $chargers->total() }} unit charger terdaftar.</p>
            </div>
            <a href="{{ route('admin.chargers.index') }}" class="btn-secondary-ev">Lihat Data Charger</a>
        </div>

        <form method="GET" action="{{ route('admin.charger-status.index') }}" class="filter-bar-ev">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode charger atau lokasi..." style="min-width: 220px;">
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['tersedia' => 'Tersedia', 'digunakan' => 'Digunakan', 'offline' => 'Offline', 'rusak' => 'Rusak'] as $val => $label)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary-ev">Terapkan</button>
            <a href="{{ route('admin.charger-status.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Charger</th>
                        <th>Charging Station</th>
                        <th>Konektor &amp; Daya</th>
                        <th>Status Saat Ini</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($chargers as $charger)
                        @php
                            $badgeClass = match($charger->status) {
                                'tersedia' => 'badge-green',
                                'digunakan' => 'badge-amber',
                                'rusak' => 'badge-red',
                                default => 'badge-gray',
                            };
                        @endphp
                        <tr>
                            <td>{{ $chargers->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $charger->kode_perangkat }}</strong></td>
                            <td>{{ $charger->location->nama_lokasi ?? '-' }}</td>
                            <td>{{ $charger->tipe_konektor }} • {{ $charger->daya_kw }} kW</td>
                            <td><span class="badge-ev {{ $badgeClass }}">{{ ucfirst($charger->status) }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.chargers.status', $charger->id_charger) }}" style="display:flex;gap:8px;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" style="height:34px;padding:0 10px;border:1px solid #d5dfdc;border-radius:7px;background:#fff;">
                                        @foreach(['tersedia' => 'Tersedia', 'digunakan' => 'Digunakan', 'offline' => 'Offline', 'rusak' => 'Rusak'] as $val => $label)
                                            <option value="{{ $val }}" @selected($charger->status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-primary-ev" style="height:34px;padding:0 12px;">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:34px;color:#82908c;">Belum ada data charger yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($chargers->hasPages())
            <div class="pagination-box">
                {{ $chargers->links() }}
            </div>
        @endif
    </div>
@endsection

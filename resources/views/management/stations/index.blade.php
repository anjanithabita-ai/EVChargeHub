@extends('layouts.admin')

@section('title', 'Kelola Charging Station')
@section('page-title', 'Kelola Charging Station')
@section('page-subtitle', 'Daftar dan pengelolaan lokasi Charging Station EVChargeHub')

@push('styles')
<style>
    .btn-edit-ev {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 34px;
        padding: 0 12px;
        border-radius: 7px;
        background: #2563eb;
        color: white;
        font-size: 12px;
        font-weight: bold;
        text-decoration: none;
    }

    .btn-delete-ev {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 34px;
        padding: 0 12px;
        border: none;
        border-radius: 7px;
        background: #dc2626;
        color: white;
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
    }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Charging Station</h3>
                <p>Kelola lokasi, alamat, jam operasional, dan perangkat charger di setiap station.</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ route('admin.station-status.index') }}" class="btn-secondary-ev">Kelola Status Station</a>
                <a href="{{ route('admin.stations.create') }}" class="btn-primary-ev">+ Tambah Station</a>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Station</th>
                        <th>Alamat</th>
                        <th>Jam Operasional</th>
                        <th>Jumlah Charger</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stations as $station)
                        @php
                            $badgeClass = match($station->status) {
                                'aktif' => 'badge-green',
                                'maintenance' => 'badge-amber',
                                default => 'badge-red',
                            };
                        @endphp
                        <tr>
                            <td>{{ $stations->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $station->nama_lokasi }}</strong></td>
                            <td>{{ $station->alamat }}</td>
                            <td>{{ $station->jam_buka ?? '-' }} - {{ $station->jam_tutup ?? '-' }}</td>
                            <td>{{ $station->chargers->count() }}</td>
                            <td><span class="badge-ev {{ $badgeClass }}">{{ ucfirst($station->status) }}</span></td>
                            <td>
                                <div style="display:flex;gap:7px;align-items:center;">
                                    <a href="{{ route('admin.stations.edit', $station->id_location) }}" class="btn-edit-ev">Edit</a>
                                    <form action="{{ route('admin.stations.destroy', $station->id_location) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus Station ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-ev">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:34px;color:#82908c;">Belum ada data Charging Station.</td>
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

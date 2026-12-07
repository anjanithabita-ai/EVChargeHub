@extends('layouts.admin')

@section('title', 'Kelola Tarif Charging')
@section('page-title', 'Kelola Tarif Charging')
@section('page-subtitle', 'Kelola harga per kWh, biaya minimum, biaya parkir, dan masa berlaku tarif per station')

@push('styles')
<style>
    .btn-edit-tariff {
        display: inline-flex;
        align-items: center;
        height: 32px;
        padding: 0 12px;
        border-radius: 7px;
        color: #006b59;
        background: #e8f5f1;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
    }

    .btn-edit-tariff:hover {
        background: #d2ece3;
    }
</style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Tarif per Station</h3>
                <p>Kelola harga charging berdasarkan lokasi station ({{ isset($tariffs) ? $tariffs->total() : 0 }} data).</p>
            </div>
            <a href="{{ route('admin.tariffs.create') }}" class="btn-primary-ev">+ Tambah Tarif</a>
        </div>

        <form action="{{ route('admin.tariffs.index') }}" method="GET" class="filter-bar-ev">
            <input type="text" name="search" placeholder="Cari nama charging station..." value="{{ request('search') }}" style="min-width:240px;">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn-primary-ev">Cari</button>
            <a href="{{ route('admin.tariffs.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Charging Station</th>
                        <th>Harga per kWh</th>
                        <th>Biaya Minimum</th>
                        <th>Biaya Parkir</th>
                        <th>Masa Berlaku</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tariffs as $tariff)
                        <tr>
                            <td>{{ $tariffs->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $tariff->location->nama_lokasi ?? 'Lokasi tidak tersedia' }}</strong>
                                <div style="font-size:11px;color:#82908c;">{{ $tariff->location->alamat ?? '-' }}</div>
                            </td>
                            <td><strong>Rp {{ number_format((float) $tariff->harga_per_kwh, 0, ',', '.') }}</strong></td>
                            <td>Rp {{ number_format((float) $tariff->biaya_minimum, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $tariff->biaya_parkir, 0, ',', '.') }}</td>
                            <td style="white-space:nowrap;">
                                {{ $tariff->berlaku_mulai ? \Illuminate\Support\Carbon::parse($tariff->berlaku_mulai)->format('d/m/Y') : '-' }}
                                <div style="font-size:11px;color:#82908c;">
                                    s.d. {{ $tariff->berlaku_selesai ? \Illuminate\Support\Carbon::parse($tariff->berlaku_selesai)->format('d/m/Y') : 'Tidak ditentukan' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge-ev {{ $tariff->status === 'aktif' ? 'badge-green' : 'badge-amber' }}">
                                    {{ ucfirst($tariff->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.tariffs.edit', $tariff->id_tariff) }}" class="btn-edit-tariff">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:38px;color:#82908c;">
                                Belum ada data tarif ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($tariffs, 'links') && $tariffs->hasPages())
            <div class="pagination-box">
                {{ $tariffs->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endsection

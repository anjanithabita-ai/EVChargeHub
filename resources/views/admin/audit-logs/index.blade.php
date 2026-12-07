@extends('layouts.admin')

@section('title', 'Audit Log Sistem')
@section('page-title', 'Audit Log Sistem')
@section('page-subtitle', 'Catatan aktivitas sistem dari transaksi charging, pembayaran, dompet, gangguan, dan akun')

@section('content')
    <div class="welcome">
        <h2>Audit Log Aktivitas Sistem</h2>
        <p>Pantau kronologi aktivitas terbaru di seluruh modul EVChargeHub untuk keperluan audit dan keamanan.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Log Aktivitas Terbaru</h3>
                <p>Menampilkan hingga 50 catatan aktivitas terbaru sesuai filter.</p>
            </div>
            <span class="badge-ev badge-green">{{ $logs->count() }} aktivitas</span>
        </div>

        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="filter-bar-ev">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari aktor, aktivitas, detail..." style="min-width:240px;">
            <select name="category">
                <option value="all" @selected($category === 'all')>Semua Kategori</option>
                <option value="charging" @selected($category === 'charging')>Sesi Charging</option>
                <option value="pembayaran" @selected($category === 'pembayaran')>Pembayaran &amp; Refund</option>
                <option value="dompet" @selected($category === 'dompet')>Dompet</option>
                <option value="gangguan" @selected($category === 'gangguan')>Laporan Gangguan</option>
                <option value="akun" @selected($category === 'akun')>Akun &amp; Role</option>
            </select>
            <button type="submit" class="btn-primary-ev">Filter</button>
            <a href="{{ route('admin.audit-logs.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kategori</th>
                        <th>Pengguna / Aktor</th>
                        <th>Aktivitas</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $catBadge = match($log['category']) {
                                'charging' => 'badge-green',
                                'pembayaran' => 'badge-blue',
                                'dompet' => 'badge-purple',
                                'gangguan' => 'badge-red',
                                default => 'badge-gray',
                            };
                        @endphp
                        <tr>
                            <td style="white-space:nowrap;">
                                {{ $log['time'] ? \Carbon\Carbon::parse($log['time'])->format('d/m/Y H:i:s') : '-' }}
                            </td>
                            <td><span class="badge-ev {{ $catBadge }}">{{ ucfirst($log['category']) }}</span></td>
                            <td><strong>{{ $log['actor'] }}</strong></td>
                            <td>{{ $log['action'] }}</td>
                            <td>{{ $log['detail'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:34px;color:#82908c;">Belum ada aktivitas tercatat untuk filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

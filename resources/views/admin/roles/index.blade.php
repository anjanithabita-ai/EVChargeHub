@extends('layouts.admin')

@section('title', 'Kelola Role dan Hak Akses')
@section('page-title', 'Kelola Role & Hak Akses')
@section('page-subtitle', 'Atur peran pengguna dan tinjau matriks hak akses setiap role')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Administrator</span>
                <div class="stat-icon">🛡️</div>
            </div>
            <div class="stat-number">{{ number_format($roleCounts['admin']) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Operator</span>
                <div class="stat-icon">⚡</div>
            </div>
            <div class="stat-number">{{ number_format($roleCounts['operator']) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">User / Pengemudi</span>
                <div class="stat-icon">👥</div>
            </div>
            <div class="stat-number">{{ number_format($roleCounts['user']) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Matriks Hak Akses Role</h3>
                <p>Ringkasan kewenangan akses berdasarkan role pada sistem EVChargeHub.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Akses Utama</th>
                        <th>Batasan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge-ev badge-purple">Admin</span></td>
                        <td>Dashboard Admin, Station, Charger, Tarif, Monitoring, Laporan, User &amp; Operator, Role, Audit Log, Refund, Rating &amp; Ulasan</td>
                        <td>Tidak dapat mengubah role akun sendiri</td>
                    </tr>
                    <tr>
                        <td><span class="badge-ev badge-blue">Operator</span></td>
                        <td>Dashboard Operator, Station, Data &amp; Status Charger, Sesi &amp; Riwayat Charging, Laporan Penggunaan, Laporan Kerusakan</td>
                        <td>Tidak dapat mengelola tarif, refund, atau role akun</td>
                    </tr>
                    <tr>
                        <td><span class="badge-ev badge-green">User</span></td>
                        <td>Cari Station, Kendaraan, Mulai/Monitor/Bayar Sesi Charging, Dompet, Ulasan Station, Laporan Kerusakan</td>
                        <td>Hanya dapat mengakses data miliknya sendiri</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Pengaturan Role Akun</h3>
                <p>Ubah role akun sesuai kebutuhan operasional.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.roles.index') }}" class="filter-bar-ev">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email..." style="min-width:240px;">
            <select name="role">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="operator" @selected(request('role') === 'operator')>Operator</option>
                <option value="user" @selected(request('role') === 'user')>User</option>
            </select>
            <button type="submit" class="btn-primary-ev">Filter</button>
            <a href="{{ route('admin.roles.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role Saat Ini</th>
                        <th>Ubah Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        @php
                            $roleBadge = match($account->role) {
                                'admin' => 'badge-purple',
                                'operator' => 'badge-blue',
                                default => 'badge-green',
                            };
                        @endphp
                        <tr>
                            <td>{{ $accounts->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $account->nama }}</strong></td>
                            <td>{{ $account->email }}</td>
                            <td><span class="badge-ev {{ $roleBadge }}">{{ ucfirst($account->role) }}</span></td>
                            <td>
                                @if($account->id_user === auth()->user()->id_user)
                                    <span style="font-size:12px;color:#82908c;">Akun Anda saat ini</span>
                                @else
                                    <form method="POST" action="{{ route('admin.roles.update', $account->id_user) }}" style="display:flex;gap:8px;align-items:center;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" style="height:34px;padding:0 10px;border:1px solid #d5dfdc;border-radius:7px;background:#fff;">
                                            @foreach(['admin' => 'Admin', 'operator' => 'Operator', 'user' => 'User'] as $rVal => $rLabel)
                                                <option value="{{ $rVal }}" @selected($account->role === $rVal)>{{ $rLabel }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-primary-ev" style="height:34px;padding:0 12px;">Simpan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:34px;color:#82908c;">Tidak ada akun ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($accounts->hasPages())
            <div class="pagination-box">
                {{ $accounts->links() }}
            </div>
        @endif
    </div>
@endsection

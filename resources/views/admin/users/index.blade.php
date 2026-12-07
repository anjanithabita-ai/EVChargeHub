@extends('layouts.admin')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')
@section('page-subtitle', 'Kelola daftar akun pengemudi kendaraan listrik di EVChargeHub')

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
                <span class="stat-label">Total User</span>
                <div class="stat-icon">👥</div>
            </div>
            <div class="stat-number">{{ number_format($totalAktif + $totalNonaktif) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">User Aktif</span>
                <div class="stat-icon">✓</div>
            </div>
            <div class="stat-number">{{ number_format($totalAktif) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">User Nonaktif</span>
                <div class="stat-icon">!</div>
            </div>
            <div class="stat-number">{{ number_format($totalNonaktif) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Akun User</h3>
                <p>Aktifkan atau nonaktifkan akses akun pengemudi.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar-ev">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email..." style="min-width:240px;">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="btn-primary-ev">Cari</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama &amp; Username</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Saldo</th>
                        <th>Status Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $user->nama }}</strong>
                                <div style="font-size:12px;color:#82908c;">{{ '@' . ($user->username ?? '-') }}</div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->nomor_telepon ?? '-' }}</td>
                            <td>Rp {{ number_format((float) ($user->saldo ?? 0), 0, ',', '.') }}</td>
                            <td>
                                <span class="badge-ev {{ ($user->status_akun ?? 'aktif') === 'aktif' ? 'badge-green' : 'badge-red' }}">
                                    {{ ucfirst($user->status_akun ?? 'aktif') }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.status', $user->id_user) }}">
                                    @csrf
                                    @method('PATCH')
                                    @php $nextStatus = ($user->status_akun ?? 'aktif') === 'aktif' ? 'nonaktif' : 'aktif'; @endphp
                                    <input type="hidden" name="status_akun" value="{{ $nextStatus }}">
                                    <button type="submit" class="{{ $nextStatus === 'nonaktif' ? 'btn-secondary-ev' : 'btn-primary-ev' }}" style="height:34px;padding:0 12px;">
                                        {{ $nextStatus === 'nonaktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:34px;color:#82908c;">Belum ada akun user terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="pagination-box">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection

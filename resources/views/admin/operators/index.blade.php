@extends('layouts.admin')

@section('title', 'Kelola Operator')
@section('page-title', 'Kelola Operator')
@section('page-subtitle', 'Tambahkan dan kelola akun operator lapangan EVChargeHub')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Operator</span>
                <div class="stat-icon">👷</div>
            </div>
            <div class="stat-number">{{ number_format($totalAktif + $totalNonaktif) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Operator Aktif</span>
                <div class="stat-icon">✓</div>
            </div>
            <div class="stat-number">{{ number_format($totalAktif) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Operator Nonaktif</span>
                <div class="stat-icon">!</div>
            </div>
            <div class="stat-number">{{ number_format($totalNonaktif) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Tambah Operator Baru</h3>
                <p>Daftarkan akun operator untuk mengelola operasional charger dan station.</p>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.operators.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;align-items:end;">
                @csrf
                <div>
                    <label style="display:block;font-size:12px;font-weight:bold;margin-bottom:6px;">Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required style="width:100%;height:38px;padding:0 11px;border:1px solid #d5dfdc;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:bold;margin-bottom:6px;">Username *</label>
                    <input type="text" name="username" value="{{ old('username') }}" required style="width:100%;height:38px;padding:0 11px;border:1px solid #d5dfdc;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:bold;margin-bottom:6px;">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;height:38px;padding:0 11px;border:1px solid #d5dfdc;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:bold;margin-bottom:6px;">No. Telepon</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" style="width:100%;height:38px;padding:0 11px;border:1px solid #d5dfdc;border-radius:8px;">
                </div>
                <div>
                    <label style="display:block;font-size:12px;font-weight:bold;margin-bottom:6px;">Password *</label>
                    <input type="password" name="password" required minlength="6" style="width:100%;height:38px;padding:0 11px;border:1px solid #d5dfdc;border-radius:8px;">
                </div>
                <div>
                    <button type="submit" class="btn-primary-ev" style="width:100%;">+ Tambah Operator</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Akun Operator</h3>
                <p>Kelola status aktif/nonaktif akun operator.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.operators.index') }}" class="filter-bar-ev">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email..." style="min-width:240px;">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="btn-primary-ev">Cari</button>
            <a href="{{ route('admin.operators.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama &amp; Username</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Status Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($operators as $op)
                        <tr>
                            <td>{{ $operators->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $op->nama }}</strong>
                                <div style="font-size:12px;color:#82908c;">{{ '@' . ($op->username ?? '-') }}</div>
                            </td>
                            <td>{{ $op->email }}</td>
                            <td>{{ $op->nomor_telepon ?? '-' }}</td>
                            <td>
                                <span class="badge-ev {{ ($op->status_akun ?? 'aktif') === 'aktif' ? 'badge-green' : 'badge-red' }}">
                                    {{ ucfirst($op->status_akun ?? 'aktif') }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.operators.status', $op->id_user) }}">
                                    @csrf
                                    @method('PATCH')
                                    @php $nextStatus = ($op->status_akun ?? 'aktif') === 'aktif' ? 'nonaktif' : 'aktif'; @endphp
                                    <input type="hidden" name="status_akun" value="{{ $nextStatus }}">
                                    <button type="submit" class="{{ $nextStatus === 'nonaktif' ? 'btn-secondary-ev' : 'btn-primary-ev' }}" style="height:34px;padding:0 12px;">
                                        {{ $nextStatus === 'nonaktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:34px;color:#82908c;">Belum ada akun operator terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($operators->hasPages())
            <div class="pagination-box">
                {{ $operators->links() }}
            </div>
        @endif
    </div>
@endsection

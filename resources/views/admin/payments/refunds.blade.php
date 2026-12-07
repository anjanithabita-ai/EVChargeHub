@extends('layouts.admin')

@section('title', 'Proses Refund Saldo Pengguna')
@section('page-title', 'Refund ke Saldo Pengguna')
@section('page-subtitle', 'Proses pengembalian dana pembayaran berhasil ke saldo dompet pengguna')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Daftar Pembayaran untuk Refund Saldo</h3>
                <p>Refund yang diproses pada halaman ini akan langsung dikreditkan ke saldo dompet pengguna.</p>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="btn-secondary-ev">← Kelola Pembayaran &amp; Duplikat</a>
        </div>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pengguna</th>
                        <th>Sesi</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td><strong>#{{ $payment->id_payment }}</strong></td>
                            <td>{{ $payment->session?->user?->nama ?? 'Pengguna' }}</td>
                            <td>#{{ $payment->id_session }}</td>
                            <td><strong>Rp {{ number_format((float) $payment->jumlah, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="badge-ev {{ $payment->status === 'refund' ? 'badge-purple' : 'badge-green' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                @if($payment->status === 'berhasil')
                                    <form method="POST" action="{{ route('admin.payments.refund', $payment->id_payment) }}" onsubmit="return confirm('Kirim refund ke saldo pengguna?')">
                                        @csrf
                                        <button type="submit" class="btn-primary-ev" style="height:34px;padding:0 12px;">Proses Refund</button>
                                    </form>
                                @else
                                    <span class="badge-ev badge-gray">✓ Sudah direfund</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:34px;color:#82908c;">Belum ada pembayaran yang dapat direfund.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="pagination-box">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
@endsection

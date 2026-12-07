@extends('layouts.admin')

@section('title', 'Kelola Pembayaran & Refund')
@section('page-title', 'Kelola Pembayaran & Refund')
@section('page-subtitle', 'Monitor transaksi pembayaran dan kelola pengembalian dana ke saldo pengguna')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
    .info-box {
        display: flex;
        gap: 13px;
        align-items: flex-start;
        background: #effaf5;
        border: 1px solid #ccefe0;
        padding: 16px 18px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .info-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        background: #d1fae5;
        color: #006b59;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .info-box strong {
        font-size: 13px;
        color: #065f46;
        display: block;
        margin-bottom: 4px;
    }

    .info-box p {
        font-size: 12px;
        color: #52756a;
        line-height: 1.55;
    }

    .btn {
        padding: 8px 12px;
        border: 0;
        border-radius: 7px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-detail { background: #e0f2fe; color: #0369a1; }
    .btn-refund { background: #fee2e2; color: #dc2626; }
    .btn-refund:hover { background: #fecaca; }
    .btn-disabled { background: #e5e7eb; color: #9ca3af; cursor: not-allowed; }

    .status,
    .duplicate-badge,
    .main-payment-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-berhasil { background: #d1fae5; color: #047857; }
    .status-pending { background: #fef3c7; color: #b45309; }
    .status-gagal { background: #fee2e2; color: #dc2626; }
    .status-refund { background: #ede9fe; color: #6d28d9; }
    .duplicate-badge { background: #fff1d6; color: #a16207; margin-top: 5px; }
    .main-payment-badge { background: #e0f2fe; color: #0369a1; margin-top: 5px; }

    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1200;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal.show { display: flex; }

    .modal-content {
        width: 100%;
        max-width: 470px;
        background: white;
        border-radius: 13px;
        padding: 24px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .close-modal {
        border: 0;
        background: none;
        font-size: 22px;
        cursor: pointer;
        color: #78909c;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid #edf1f0;
        font-size: 12px;
    }

    .detail-row span:first-child { color: #78909c; }
    .detail-row span:last-child { text-align: right; font-weight: 600; }

    .warning-box {
        padding: 14px;
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 16px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 18px;
    }

    .checkbox-row {
        display: flex;
        gap: 9px;
        font-size: 12px;
        line-height: 1.5;
    }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    <div class="info-box">
        <div class="info-icon"><i class="fa-solid fa-circle-info"></i></div>
        <div>
            <strong>Informasi Pembayaran dan Refund</strong>
            <p>
                Halaman ini menampilkan seluruh transaksi pembayaran beserta indikasi pembayaran ganda.
                Untuk memproses refund pembayaran yang berhasil langsung ke saldo dompet pengguna, Anda juga dapat membuka halaman
                <a href="{{ route('admin.payments.refunds') }}" style="color:#006b59;font-weight:bold;text-decoration:underline;">Proses Refund Saldo</a>.
            </p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Pembayaran Berhasil</span>
                <div class="stat-icon"><i class="fa-solid fa-wallet"></i></div>
            </div>
            <div class="stat-number" style="font-size:20px;">Rp {{ number_format($totalNominal ?? 0, 0, ',', '.') }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Transaksi</span>
                <div class="stat-icon"><i class="fa-solid fa-receipt"></i></div>
            </div>
            <div class="stat-number">{{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Pembayaran Ganda</span>
                <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
            </div>
            <div class="stat-number">{{ number_format($totalPerluPemeriksaan ?? 0, 0, ',', '.') }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Refund</span>
                <div class="stat-icon"><i class="fa-solid fa-rotate-left"></i></div>
            </div>
            <div class="stat-number">{{ number_format($totalRefund ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Data Pembayaran Pengguna</h3>
                <p>Periksa riwayat pembayaran, identifikasi duplikasi, dan kelola refund.</p>
            </div>
            <a href="{{ route('admin.payments.refunds') }}" class="btn-primary-ev">
                Buka Antrean Refund Saldo
            </a>
        </div>

        <form action="{{ route('admin.payments.index') }}" method="GET" class="filter-bar-ev">
            <input type="text" name="search" placeholder="Cari ID, nama, email..." value="{{ $search ?? '' }}" style="min-width:220px;">
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['berhasil'=>'Berhasil','pending'=>'Pending','gagal'=>'Gagal','refund'=>'Refund'] as $key=>$label)
                    <option value="{{ $key }}" {{ ($filterStatus ?? '') == $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <button class="btn-primary-ev" type="submit">Cari</button>
            <a href="{{ route('admin.payments.index') }}" class="btn-secondary-ev">Reset</a>
        </form>

        <div class="table-wrapper">
            <table class="admin-table" style="min-width:1000px;">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Pengguna</th>
                        <th>ID Sesi</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        @php
                            $status = strtolower($payment->status ?? '');
                            $tanggal = $payment->waktu_pembayaran ?? $payment->created_at;
                            $statusClass = match($status) {
                                'berhasil' => 'status-berhasil',
                                'pending' => 'status-pending',
                                'gagal' => 'status-gagal',
                                'refund' => 'status-refund',
                                default => 'status-pending',
                            };
                            $isDuplicate = (bool) ($payment->indikasi_duplikat ?? false);
                        @endphp
                        <tr>
                            <td><strong>#{{ $payment->id_payment }}</strong></td>
                            <td>
                                <strong>{{ $payment->nama_user ?? 'Pengguna' }}</strong>
                                <div style="font-size:11px;color:#82908c;">{{ $payment->email_user ?? '-' }}</div>
                            </td>
                            <td>#{{ $payment->id_session ?? '-' }}</td>
                            <td><strong>Rp {{ number_format($payment->jumlah ?? 0, 0, ',', '.') }}</strong></td>
                            <td>{{ ucfirst($payment->metode ?? '-') }}</td>
                            <td>{{ $tanggal ? \Carbon\Carbon::parse($tanggal)->format('d/m/Y H:i') : '-' }}</td>
                            <td>
                                <span class="status {{ $statusClass }}">{{ ucfirst($payment->status ?? '-') }}</span>
                                @if($status === 'berhasil' && $isDuplicate)
                                    <br><span class="duplicate-badge">Pembayaran ganda</span>
                                @elseif($status === 'berhasil')
                                    <br><span class="main-payment-badge">Pembayaran utama</span>
                                @elseif($status === 'refund')
                                    <br><span class="duplicate-badge">Refund diproses</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;align-items:center;">
                                    <button
                                        class="btn btn-detail"
                                        type="button"
                                        onclick="showDetail(this)"
                                        data-id="{{ $payment->id_payment }}"
                                        data-session="{{ $payment->id_session ?? '-' }}"
                                        data-user="{{ $payment->nama_user ?? 'Pengguna' }}"
                                        data-email="{{ $payment->email_user ?? '-' }}"
                                        data-jumlah="{{ number_format($payment->jumlah ?? 0, 0, ',', '.') }}"
                                        data-metode="{{ ucfirst($payment->metode ?? '-') }}"
                                        data-tanggal="{{ $tanggal ? \Carbon\Carbon::parse($tanggal)->format('d/m/Y H:i') : '-' }}"
                                        data-status="{{ ucfirst($payment->status ?? '-') }}"
                                        data-referensi="{{ $payment->referensi_gateway ?? '-' }}"
                                        data-keterangan="{{ $isDuplicate ? 'Pembayaran tambahan / terindikasi ganda' : 'Pembayaran utama atau tidak terindikasi ganda' }}"
                                    >
                                        Detail
                                    </button>

                                    @if($status === 'refund')
                                        <button class="btn btn-disabled" type="button" disabled>Sudah Refund</button>
                                    @elseif($status === 'berhasil')
                                        <button
                                            class="btn btn-refund"
                                            type="button"
                                            onclick="showRefund('{{ $payment->id_payment }}', '{{ number_format($payment->jumlah ?? 0, 0, ',', '.') }}')"
                                        >
                                            Refund
                                        </button>
                                    @else
                                        <button class="btn btn-disabled" type="button" disabled>Tidak Tersedia</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:34px;color:#82908c;">Belum ada transaksi pembayaran.</td>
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

    <!-- MODAL DETAIL -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detail Transaksi</h3>
                <button class="close-modal" onclick="closeModal('detailModal')">&times;</button>
            </div>
            <div class="detail-row"><span>ID Transaksi</span><span id="detail-id">-</span></div>
            <div class="detail-row"><span>ID Sesi</span><span id="detail-session">-</span></div>
            <div class="detail-row"><span>Pengguna</span><span id="detail-user">-</span></div>
            <div class="detail-row"><span>Email</span><span id="detail-email">-</span></div>
            <div class="detail-row"><span>Jumlah</span><span id="detail-jumlah">-</span></div>
            <div class="detail-row"><span>Metode</span><span id="detail-metode">-</span></div>
            <div class="detail-row"><span>Tanggal</span><span id="detail-tanggal">-</span></div>
            <div class="detail-row"><span>Status</span><span id="detail-status">-</span></div>
            <div class="detail-row"><span>Referensi Gateway</span><span id="detail-referensi">-</span></div>
            <div class="detail-row"><span>Keterangan</span><span id="detail-keterangan">-</span></div>
            <div class="modal-footer">
                <button class="btn-primary-ev" onclick="closeModal('detailModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL REFUND -->
    <div class="modal" id="refundModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Konfirmasi Refund</h3>
                <button class="close-modal" onclick="closeModal('refundModal')">&times;</button>
            </div>
            <div class="warning-box">
                <strong>Dana refund akan dikirim ke Saldo Dompet EVChargeHub pengguna.</strong><br>
                Pastikan transaksi ini memang layak direfund sebelum melanjutkan.
            </div>
            <div class="detail-row"><span>ID Transaksi</span><strong id="refund-id">-</strong></div>
            <div class="detail-row"><span>Nominal</span><strong id="refund-amount">-</strong></div>
            <div class="detail-row"><span>Tujuan refund</span><strong>Saldo Dompet Pengguna</strong></div>
            <form id="refundForm" method="POST">
                @csrf
                <label class="checkbox-row" style="margin-top:16px">
                    <input type="checkbox" name="konfirmasi" value="1" required>
                    <span>Saya sudah memeriksa transaksi ini dan menyetujui pengembalian dana ke saldo pengguna.</span>
                </label>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary-ev" onclick="closeModal('refundModal')">Batal</button>
                    <button type="submit" class="btn btn-refund">Konfirmasi Refund</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function showDetail(button) {
    const fields = ['id', 'session', 'user', 'email', 'jumlah', 'metode', 'tanggal', 'status', 'referensi', 'keterangan'];
    fields.forEach(field => {
        document.getElementById('detail-' + field).textContent = button.dataset[field] || '-';
    });
    document.getElementById('detailModal').classList.add('show');
}

function showRefund(id, amount) {
    document.getElementById('refund-id').textContent = '#' + id;
    document.getElementById('refund-amount').textContent = 'Rp ' + amount;
    document.getElementById('refundForm').action = '/admin/payments/' + encodeURIComponent(id) + '/refund';
    document.getElementById('refundModal').classList.add('show');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}

document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(event) {
        if (event.target === this) {
            this.classList.remove('show');
        }
    });
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(modal => modal.classList.remove('show'));
    }
});
</script>
@endpush

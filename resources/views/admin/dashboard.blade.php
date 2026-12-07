@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Ringkasan sistem dan akses cepat pengelolaan EVChargeHub')

@push('styles')
<style>
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 26px;
    }

    .quick-card {
        background: white;
        border: 1px solid #e5e9e8;
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        min-width: 0;
    }

    .quick-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
        border-color: #9fe3cc;
    }

    .quick-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #e8f5f1;
        color: #006b59;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .quick-info {
        flex: 1;
        min-width: 0;
    }

    .quick-info strong {
        display: block;
        color: #263b36;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .quick-info span {
        display: block;
        color: #7a8884;
        font-size: 12px;
        line-height: 1.45;
    }

    .quick-arrow {
        color: #006b59;
        font-size: 18px;
        font-weight: bold;
        flex-shrink: 0;
    }

    .section-heading {
        font-size: 16px;
        font-weight: bold;
        color: #263b36;
        margin-bottom: 14px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .info-box-item {
        background: #f8fbfa;
        border: 1px solid #edf0ef;
        border-radius: 12px;
        padding: 16px;
    }

    .info-box-item small {
        display: block;
        color: #7a8884;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .info-box-item strong {
        color: #006b59;
        font-size: 14px;
    }

    @media (max-width: 1100px) {
        .quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .quick-grid,
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="welcome">
        <h2>Halo, {{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin' }}!</h2>
        <p>
            Selamat datang di panel Admin EVChargeHub. Kelola charging station, charger, tarif, sesi charging,
            laporan, pengguna &amp; operator, hak akses, audit log, pembayaran refund, serta ulasan dari satu tempat.
        </p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total User</span>
                <div class="stat-icon">👥</div>
            </div>
            <div class="stat-number">{{ number_format($totalUsers ?? 0) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Operator</span>
                <div class="stat-icon">👷</div>
            </div>
            <div class="stat-number">{{ number_format($totalOperators ?? 0) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Charging Station</span>
                <div class="stat-icon">📍</div>
            </div>
            <div class="stat-number">{{ number_format($totalLocations ?? 0) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Charger</span>
                <div class="stat-icon">🔌</div>
            </div>
            <div class="stat-number">{{ number_format($totalChargers ?? 0) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Sesi Charging</span>
                <div class="stat-icon">⚡</div>
            </div>
            <div class="stat-number">{{ number_format($totalSessions ?? 0) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pendapatan</span>
                <div class="stat-icon">Rp</div>
            </div>
            <div class="stat-number" style="font-size:21px;">
                Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Laporan Gangguan</span>
                <div class="stat-icon">🔧</div>
            </div>
            <div class="stat-number">{{ number_format($totalReports ?? 0) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Rating &amp; Ulasan</span>
                <div class="stat-icon">★</div>
            </div>
            <div class="stat-number">{{ number_format($totalReviews ?? 0) }}</div>
        </div>
    </div>

    <div class="section-heading">Akses Cepat Modul Admin</div>
    <div class="quick-grid">
        <a href="{{ route('admin.stations.index') }}" class="quick-card">
            <div class="quick-icon">📍</div>
            <div class="quick-info">
                <strong>Kelola Charging Station</strong>
                <span>Tambah, ubah, dan kelola lokasi station</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.charger-status.index') }}" class="quick-card">
            <div class="quick-icon">🔌</div>
            <div class="quick-info">
                <strong>Monitor Status Charger</strong>
                <span>Pantau &amp; ubah status ketersediaan charger</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.tariffs.index') }}" class="quick-card">
            <div class="quick-icon">💰</div>
            <div class="quick-info">
                <strong>Kelola Tarif Charging</strong>
                <span>Atur harga per kWh, minimum, &amp; parkir</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.monitoring.index') }}" class="quick-card">
            <div class="quick-icon">⚡</div>
            <div class="quick-info">
                <strong>Monitor Sesi Charging</strong>
                <span>Pantau sesi berlangsung &amp; riwayat sesi</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.reports.index', ['tab' => 'pendapatan']) }}" class="quick-card">
            <div class="quick-icon">📊</div>
            <div class="quick-info">
                <strong>Laporan Sistem</strong>
                <span>Pendapatan, penggunaan, &amp; gangguan charger</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="quick-card">
            <div class="quick-icon">👥</div>
            <div class="quick-info">
                <strong>Kelola User &amp; Operator</strong>
                <span>Kelola akun pengemudi, operator, dan role</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.payments.index') }}" class="quick-card">
            <div class="quick-icon">💳</div>
            <div class="quick-info">
                <strong>Kelola Refund Pembayaran</strong>
                <span>Periksa transaksi &amp; proses refund saldo</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.audit-logs.index') }}" class="quick-card">
            <div class="quick-icon">🛡️</div>
            <div class="quick-info">
                <strong>Audit Log Sistem</strong>
                <span>Pantau aktivitas sistem secara kronologis</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>

        <a href="{{ route('admin.reviews.index') }}" class="quick-card">
            <div class="quick-icon">★</div>
            <div class="quick-info">
                <strong>Kelola Rating &amp; Ulasan</strong>
                <span>Tinjau feedback pengguna pada station</span>
            </div>
            <span class="quick-arrow">→</span>
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3>Informasi Sistem</h3>
                <p>Status operasional aplikasi EVChargeHub</p>
            </div>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-box-item">
                    <small>Status Sistem</small>
                    <strong>Sistem Berjalan Normal</strong>
                </div>
                <div class="info-box-item">
                    <small>Total Pembayaran Tercatat</small>
                    <strong>{{ number_format($totalPayments ?? 0) }} Transaksi</strong>
                </div>
                <div class="info-box-item">
                    <small>Role Saat Ini</small>
                    <strong>Administrator</strong>
                </div>
            </div>
        </div>
    </div>
@endsection

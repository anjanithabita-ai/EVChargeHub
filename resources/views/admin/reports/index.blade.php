@extends('layouts.admin')

@section('title', 'Laporan Sistem')
@section('page-title', 'Laporan EVChargeHub')
@section('page-subtitle', 'Pantau laporan pendapatan, penggunaan charger, dan gangguan perangkat')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .tab-navigation {
        display: inline-flex;
        gap: 6px;
        background: white;
        border: 1px solid #e5e9e8;
        padding: 6px;
        border-radius: 10px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .tab-link {
        padding: 10px 16px;
        border-radius: 7px;
        color: #52645e;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        transition: 0.2s;
    }

    .tab-link:hover {
        background: #e8f5f1;
        color: #006b59;
    }

    .tab-link.active {
        background: #006b59;
        color: white;
    }

    .period-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .period-form label {
        font-size: 12px;
        font-weight: bold;
        color: #52645e;
    }

    .period-select {
        height: 38px;
        padding: 0 12px;
        border: 1px solid #d5dfdc;
        border-radius: 8px;
        background: white;
        color: #263b36;
        font-size: 13px;
    }

    .chart-container {
        position: relative;
        height: 320px;
        width: 100%;
    }

    .usage-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .usage-box {
        background: #f8fbfa;
        border: 1px solid #edf0ef;
        padding: 16px;
        border-radius: 10px;
    }

    .usage-box small {
        display: block;
        font-size: 12px;
        color: #7a8884;
        margin-bottom: 7px;
    }

    .usage-box strong {
        font-size: 20px;
        color: #006b59;
    }

    .top-charger {
        padding: 16px;
        background: #e8f5f1;
        border-radius: 10px;
        margin-bottom: 20px;
        color: #065f46;
        font-size: 13px;
        line-height: 1.65;
    }

    .usage-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .usage-info {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .progress-track {
        width: 100%;
        height: 10px;
        border-radius: 20px;
        background: #edf1ef;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        border-radius: 20px;
        background: #006b59;
    }

    @media (max-width: 750px) {
        .usage-summary {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="tab-navigation">
        <a href="{{ route('admin.reports.index', ['tab' => 'pendapatan', 'periode' => $periode]) }}"
           class="tab-link {{ $tab === 'pendapatan' ? 'active' : '' }}">
            Laporan Pendapatan
        </a>
        <a href="{{ route('admin.reports.index', ['tab' => 'penggunaan', 'periode' => $periode]) }}"
           class="tab-link {{ $tab === 'penggunaan' ? 'active' : '' }}">
            Laporan Penggunaan Charger
        </a>
        <a href="{{ route('admin.reports.index', ['tab' => 'gangguan', 'periode' => $periode]) }}"
           class="tab-link {{ $tab === 'gangguan' ? 'active' : '' }}">
            Laporan Gangguan Charger
        </a>
    </div>

    @if($tab === 'pendapatan')
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Laporan Pendapatan</h3>
                    <p>Ringkasan transaksi pembayaran yang berhasil.</p>
                </div>
                <form method="GET" action="{{ route('admin.reports.index') }}" class="period-form">
                    <input type="hidden" name="tab" value="pendapatan">
                    <label for="periode">Periode</label>
                    <select name="periode" id="periode" class="period-select" onchange="this.form.submit()">
                        @foreach($daftarPeriode as $item)
                            <option value="{{ $item['value'] }}" @selected($periode === $item['value'])>{{ $item['label'] }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Pendapatan</span>
                    <div class="stat-icon">Rp</div>
                </div>
                <div class="stat-number" style="font-size:22px;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Transaksi</span>
                    <div class="stat-icon">🧾</div>
                </div>
                <div class="stat-number">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Rata-rata Transaksi</span>
                    <div class="stat-icon">📈</div>
                </div>
                <div class="stat-number" style="font-size:22px;">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Grafik Pendapatan Harian</h3>
                    <p>Perkembangan pendapatan pada {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

    @elseif($tab === 'penggunaan')
        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Laporan Penggunaan Charger</h3>
                    <p>Rekap penggunaan setiap charger berdasarkan sesi charging yang selesai.</p>
                </div>
                <form method="GET" action="{{ route('admin.reports.index') }}" class="period-form">
                    <input type="hidden" name="tab" value="penggunaan">
                    <label for="periode">Periode</label>
                    <select name="periode" id="periode" class="period-select" onchange="this.form.submit()">
                        @foreach($daftarPeriode as $item)
                            <option value="{{ $item['value'] }}" @selected($periode === $item['value'])>{{ $item['label'] }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="card-body">
                <div class="usage-summary">
                    <div class="usage-box">
                        <small>Total Sesi Charging</small>
                        <strong>{{ number_format($totalSesiPenggunaan, 0, ',', '.') }}</strong>
                    </div>
                    <div class="usage-box">
                        <small>Total Energi Digunakan</small>
                        <strong>{{ number_format((float) $totalKwh, 2, ',', '.') }} kWh</strong>
                    </div>
                    <div class="usage-box">
                        <small>Total Durasi Penggunaan</small>
                        <strong>{{ number_format($totalDurasi / 60, 1, ',', '.') }} jam</strong>
                    </div>
                </div>

                @if($chargerTeratas)
                    <div class="top-charger">
                        <strong>Charger Paling Sering Digunakan:</strong>
                        {{ $chargerTeratas->kode_perangkat }} — {{ $chargerTeratas->nama_lokasi ?? 'Station tidak diketahui' }}
                        (<strong>{{ $chargerTeratas->total_sesi }} sesi</strong> pada periode ini).
                    </div>
                @endif

                @if($penggunaanCharger->count() > 0)
                    @php $sesiMaksimum = max((int) $penggunaanCharger->max('total_sesi'), 1); @endphp
                    <div class="usage-list">
                        @foreach($penggunaanCharger as $charger)
                            <div>
                                <div class="usage-info">
                                    <strong>{{ $charger->kode_perangkat ?? 'Charger' }} <span style="font-weight:normal;color:#7a8884;">— {{ $charger->nama_lokasi ?? 'Station tidak diketahui' }}</span></strong>
                                    <span>{{ $charger->total_sesi }} sesi</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-bar" style="width: {{ ($charger->total_sesi / $sesiMaksimum) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:30px;color:#82908c;">Belum terdapat sesi charging yang selesai pada periode ini.</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Detail Penggunaan Charger</h3>
                    <p>Rincian jumlah sesi, energi, dan durasi setiap charger.</p>
                </div>
            </div>
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Charger</th>
                            <th>Station</th>
                            <th>Konektor</th>
                            <th>Jumlah Sesi</th>
                            <th>Total Energi</th>
                            <th>Durasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penggunaanCharger as $index => $charger)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $charger->kode_perangkat }}</strong></td>
                                <td>{{ $charger->nama_lokasi ?? '-' }}</td>
                                <td>{{ $charger->tipe_konektor ?? '-' }}</td>
                                <td>{{ $charger->total_sesi }} sesi</td>
                                <td>{{ number_format((float) $charger->total_kwh, 2, ',', '.') }} kWh</td>
                                <td>{{ number_format($charger->total_durasi / 60, 1, ',', '.') }} jam</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;padding:34px;color:#82908c;">Data penggunaan charger belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($tab === 'gangguan')
        <div class="stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Charger Bermasalah</span>
                    <div class="stat-icon">🔧</div>
                </div>
                <div class="stat-number">{{ $gangguanCharger->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Charger Offline</span>
                    <div class="stat-icon">•</div>
                </div>
                <div class="stat-number">{{ $gangguanCharger->where('status', 'offline')->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Rusak / Maintenance</span>
                    <div class="stat-icon">!</div>
                </div>
                <div class="stat-number">
                    {{ $gangguanCharger->filter(fn ($item) => in_array(strtolower($item->status), ['maintenance', 'error', 'rusak']))->count() }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3>Daftar Gangguan Charger</h3>
                    <p>Perangkat charger dengan status Offline, Rusak, atau Maintenance.</p>
                </div>
                <a href="{{ route('admin.charger-status.index') }}" class="btn-secondary-ev">Kelola Status Charger</a>
            </div>
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Charger</th>
                            <th>Station</th>
                            <th>Jenis Gangguan</th>
                            <th>Status Penanganan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gangguanCharger as $index => $gangguan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $gangguan->kode_perangkat }}</strong></td>
                                <td>{{ $gangguan->nama_lokasi ?? '-' }}</td>
                                <td>
                                    @if(strtolower($gangguan->status) === 'offline')
                                        <span class="badge-ev badge-red">Offline</span>
                                    @elseif(strtolower($gangguan->status) === 'maintenance')
                                        <span class="badge-ev badge-amber">Maintenance</span>
                                    @else
                                        <span class="badge-ev badge-red">{{ ucfirst($gangguan->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-ev {{ $gangguan->warna_status === 'warning' ? 'badge-amber' : ($gangguan->warna_status === 'success' ? 'badge-green' : 'badge-red') }}">
                                        {{ $gangguan->status_penanganan }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:34px;color:#82908c;">Tidak ada gangguan charger saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@if($tab === 'pendapatan')
@push('scripts')
<script>
    const chartLabels = @json($labelGrafik);
    const chartValues = @json($dataGrafik);
    const chartCanvas = document.getElementById('revenueChart');

    new Chart(chartCanvas, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: chartValues,
                borderColor: '#006b59',
                backgroundColor: 'rgba(0, 107, 89, 0.12)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 3,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: true, position: 'top' },
                tooltip: {
                    callbacks: {
                        label: (context) => 'Pendapatan: Rp ' + new Intl.NumberFormat('id-ID').format(context.raw)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (value) => 'Rp ' + new Intl.NumberFormat('id-ID').format(value)
                    }
                },
                x: { title: { display: true, text: 'Tanggal' } }
            }
        }
    });
</script>
@endpush
@endif

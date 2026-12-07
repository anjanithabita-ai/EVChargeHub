@extends('layouts.admin')

@section('title', 'Monitor Sesi Charging')
@section('page-title', 'Monitor Sesi Charging')
@section('page-subtitle', 'Pantau aktivitas dan kondisi sesi pengisian kendaraan listrik secara real-time')

@push('styles')
<style>
    .refresh-area {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .auto-refresh {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        color: #52645e;
        background: white;
        padding: 0 12px;
        height: 38px;
        border: 1px solid #d5dfdc;
        border-radius: 8px;
    }

    .auto-refresh input {
        accent-color: #006b59;
        cursor: pointer;
    }

    .live-label {
        background: #e8f7ef;
        color: #16865d;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .btn-detail {
        background: #e8f5f1;
        color: #006b59;
        border: 0;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-detail:hover {
        background: #d2ece3;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 40, 34, 0.55);
        z-index: 1200;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal-overlay.show { display: flex; }

    .modal {
        width: 100%;
        max-width: 500px;
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        padding: 18px 22px;
        background: #006b59;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-close {
        background: transparent;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }

    .modal-body { padding: 20px 22px; }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid #edf1ef;
        font-size: 13px;
    }

    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: #7a8884; }
    .detail-value { color: #263b36; font-weight: bold; text-align: right; }
</style>
@endpush

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Ringkasan Sesi Charging</h3>
                <p>Pantau sesi yang sedang aktif maupun yang telah selesai.</p>
            </div>
            <div class="refresh-area">
                <label class="auto-refresh">
                    <input type="checkbox" id="autoRefresh">
                    Auto Refresh (30 detik)
                </label>
                <button class="btn-primary-ev" onclick="refreshPage()">↻ Refresh</button>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Sesi Charging</span>
                <div class="stat-icon">📊</div>
            </div>
            <div class="stat-number">{{ $totalSessions }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Sedang Berlangsung</span>
                <div class="stat-icon">⚡</div>
            </div>
            <div class="stat-number">{{ $totalActive }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Sesi Selesai</span>
                <div class="stat-icon">✓</div>
            </div>
            <div class="stat-number">{{ $totalCompleted }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Gagal / Dibatalkan</span>
                <div class="stat-icon">!</div>
            </div>
            <div class="stat-number">{{ $totalFailed }}</div>
        </div>
    </div>

    <!-- ACTIVE SESSIONS -->
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Sesi Charging Aktif</h3>
                <p>Daftar kendaraan yang sedang melakukan pengisian daya.</p>
            </div>
            <span class="live-label">● LIVE MONITORING</span>
        </div>

        @if($activeSessions->count() > 0)
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Charging Station</th>
                            <th>Charger</th>
                            <th>Durasi</th>
                            <th>Energi</th>
                            <th>Waktu Mulai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeSessions as $session)
                            <tr>
                                <td>
                                    <strong>{{ $session->user->nama ?? 'Pengguna' }}</strong>
                                    <div style="font-size:11px;color:#82908c;">{{ $session->vehicle->merek ?? '' }} {{ $session->vehicle->model ?? 'Kendaraan' }}</div>
                                </td>
                                <td>
                                    <strong>{{ $session->charger->location->nama_lokasi ?? '-' }}</strong>
                                    <div style="font-size:11px;color:#82908c;">{{ $session->charger->location->alamat ?? '' }}</div>
                                </td>
                                <td>
                                    <strong>{{ $session->charger->kode_perangkat ?? '-' }}</strong>
                                    <div style="font-size:11px;color:#82908c;">{{ $session->charger->tipe_konektor ?? '-' }}</div>
                                </td>
                                <td>{{ $session->durasi_monitoring }} menit</td>
                                <td>{{ number_format((float) $session->energi_kwh, 2, ',', '.') }} kWh</td>
                                <td>{{ $session->waktu_mulai ? $session->waktu_mulai->format('d/m/Y H:i') : '-' }}</td>
                                <td><span class="badge-ev badge-green">● Sedang Mengisi</span></td>
                                <td>
                                    <button
                                        class="btn-detail"
                                        onclick="showDetail(this)"
                                        data-user="{{ $session->user->nama ?? 'Pengguna' }}"
                                        data-vehicle="{{ trim(($session->vehicle->merek ?? '') . ' ' . ($session->vehicle->model ?? '')) ?: '-' }}"
                                        data-station="{{ $session->charger->location->nama_lokasi ?? '-' }}"
                                        data-charger="{{ $session->charger->kode_perangkat ?? '-' }}"
                                        data-connector="{{ $session->charger->tipe_konektor ?? '-' }}"
                                        data-duration="{{ $session->durasi_monitoring }} menit"
                                        data-energy="{{ number_format((float) $session->energi_kwh, 2, ',', '.') }} kWh"
                                        data-start="{{ $session->waktu_mulai ? $session->waktu_mulai->format('d/m/Y H:i') : '-' }}"
                                        data-cost="Rp {{ number_format((float) $session->total_biaya, 0, ',', '.') }}"
                                    >
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center;padding:38px 20px;color:#82908c;">
                <div style="font-size:32px;margin-bottom:8px;">🔌</div>
                <strong style="display:block;color:#263b36;margin-bottom:4px;">Belum Ada Sesi Charging Aktif</strong>
                <p style="font-size:13px;">Saat ini tidak ada kendaraan yang sedang melakukan pengisian daya.</p>
            </div>
        @endif
    </div>

    <!-- HISTORY -->
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Riwayat Sesi Charging Terbaru</h3>
                <p>Informasi sesi charging yang telah selesai atau tidak dilanjutkan.</p>
            </div>
        </div>

        @if($historySessions->count() > 0)
            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Charging Station</th>
                            <th>Charger</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                            <th>Energi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($historySessions as $session)
                            <tr>
                                <td><strong>{{ $session->user->nama ?? 'Pengguna' }}</strong></td>
                                <td>{{ $session->charger->location->nama_lokasi ?? '-' }}</td>
                                <td>{{ $session->charger->kode_perangkat ?? '-' }}</td>
                                <td>{{ $session->waktu_mulai ? $session->waktu_mulai->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $session->waktu_selesai ? $session->waktu_selesai->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ number_format((float) $session->energi_kwh, 2, ',', '.') }} kWh</td>
                                <td>
                                    @if($session->status === 'selesai')
                                        <span class="badge-ev badge-green">Selesai</span>
                                    @elseif($session->status === 'gagal')
                                        <span class="badge-ev badge-red">Gagal</span>
                                    @else
                                        <span class="badge-ev badge-amber">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($historySessions->hasPages())
                <div class="pagination-box">
                    {{ $historySessions->links() }}
                </div>
            @endif
        @else
            <div style="text-align:center;padding:38px 20px;color:#82908c;">
                <p style="font-size:13px;">Riwayat sesi charging akan muncul di sini.</p>
            </div>
        @endif
    </div>

    <!-- MODAL DETAIL -->
    <div class="modal-overlay" id="detailModal">
        <div class="modal">
            <div class="modal-header">
                <h3>Detail Sesi Charging</h3>
                <button class="modal-close" onclick="closeDetail()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="detail-row"><span class="detail-label">Nama Pengguna</span><span class="detail-value" id="detailUser">-</span></div>
                <div class="detail-row"><span class="detail-label">Kendaraan</span><span class="detail-value" id="detailVehicle">-</span></div>
                <div class="detail-row"><span class="detail-label">Charging Station</span><span class="detail-value" id="detailStation">-</span></div>
                <div class="detail-row"><span class="detail-label">Kode Charger</span><span class="detail-value" id="detailCharger">-</span></div>
                <div class="detail-row"><span class="detail-label">Tipe Konektor</span><span class="detail-value" id="detailConnector">-</span></div>
                <div class="detail-row"><span class="detail-label">Durasi Charging</span><span class="detail-value" id="detailDuration">-</span></div>
                <div class="detail-row"><span class="detail-label">Energi Digunakan</span><span class="detail-value" id="detailEnergy">-</span></div>
                <div class="detail-row"><span class="detail-label">Waktu Mulai</span><span class="detail-value" id="detailStart">-</span></div>
                <div class="detail-row"><span class="detail-label">Total Biaya Sementara</span><span class="detail-value" id="detailCost">-</span></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function refreshPage() {
        window.location.reload();
    }

    const autoRefresh = document.getElementById('autoRefresh');
    if (localStorage.getItem('monitoringAutoRefresh') === 'true') {
        autoRefresh.checked = true;
    }

    let refreshInterval = null;
    function startAutoRefresh() {
        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(() => window.location.reload(), 30000);
    }
    function stopAutoRefresh() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
            refreshInterval = null;
        }
    }
    if (autoRefresh.checked) startAutoRefresh();
    autoRefresh.addEventListener('change', function () {
        localStorage.setItem('monitoringAutoRefresh', this.checked);
        this.checked ? startAutoRefresh() : stopAutoRefresh();
    });

    function showDetail(button) {
        document.getElementById('detailUser').textContent = button.dataset.user;
        document.getElementById('detailVehicle').textContent = button.dataset.vehicle;
        document.getElementById('detailStation').textContent = button.dataset.station;
        document.getElementById('detailCharger').textContent = button.dataset.charger;
        document.getElementById('detailConnector').textContent = button.dataset.connector;
        document.getElementById('detailDuration').textContent = button.dataset.duration;
        document.getElementById('detailEnergy').textContent = button.dataset.energy;
        document.getElementById('detailStart').textContent = button.dataset.start;
        document.getElementById('detailCost').textContent = button.dataset.cost;
        document.getElementById('detailModal').classList.add('show');
    }

    function closeDetail() {
        document.getElementById('detailModal').classList.remove('show');
    }

    document.getElementById('detailModal').addEventListener('click', function (event) {
        if (event.target === this) closeDetail();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeDetail();
    });
</script>
@endpush

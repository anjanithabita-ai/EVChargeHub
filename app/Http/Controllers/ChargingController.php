<?php

namespace App\Http\Controllers;

use App\Models\Charger;
use App\Models\ChargingSession;
use App\Models\Tariff;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\StationReview;

class ChargingController extends Controller
{
    // =========================================================
    // PESAN STATUS CHARGER
    // =========================================================

    private function chargerUnavailableMessage($status)
    {
        switch ($status) {
            case 'rusak':
                return 'Charger sedang rusak dan tidak dapat digunakan. Silakan pilih charger lain.';

            case 'offline':
                return 'Charger sedang offline dan tidak dapat digunakan. Silakan pilih charger lain.';

            case 'digunakan':
                return 'Charger sedang digunakan oleh pengguna lain. Silakan pilih charger lain.';

            default:
                return 'Charger tidak tersedia. Silakan pilih charger lain.';
        }
    }


    // =========================================================
    // 1. HALAMAN PILIH CHARGER
    // =========================================================

    public function create(Charger $charger)
    {
        if ((float) Auth::user()->saldo < 100000) {
            return redirect()->route('user.wallet')->with('error', 'Saldo minimum Rp100.000 wajib tersedia sebelum memulai charging. Silakan top up terlebih dahulu.');
        }

        $charger = Charger::whereKey($charger->getKey())
            ->firstOrFail();

        if ($charger->status !== 'tersedia') {
            return redirect()
                ->back()
                ->with(
                    'error',
                    $this->chargerUnavailableMessage($charger->status)
                );
        }

        $vehicles = Auth::user()->vehicles;

        if ($vehicles->isEmpty()) {
            return redirect()
                ->route('vehicles.create')
                ->with(
                    'error',
                    'Silakan tambahkan kendaraan terlebih dahulu.'
                );
        }

        return view(
            'user.charging.create',
            compact('charger', 'vehicles')
        );
    }


    // =========================================================
    // 2. MEMULAI CHARGING
    // =========================================================

    public function start(Request $request, Charger $charger)
    {
        $validated = $request->validate([
            'id_vehicle' => ['required', 'integer'],
        ]);

        $chargerId = $charger->id_charger;

        return DB::transaction(function () use (
            $validated,
            $chargerId
        ) {

            // Kunci data charger
            $charger = Charger::where('id_charger', $chargerId)
                ->lockForUpdate()
                ->firstOrFail();

            // Saldo jaminan minimum wajib tersedia sebelum charging dimulai.
            $user = \App\Models\User::where('id_user', Auth::user()->id_user)
                ->lockForUpdate()->firstOrFail();
            if ((float) $user->saldo < 100000) {
                return redirect()->route('user.wallet')
                    ->with('error', 'Saldo minimum Rp100.000 wajib tersedia sebelum memulai charging. Silakan top up terlebih dahulu.');
            }

            // Cek status charger
            if ($charger->status !== 'tersedia') {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        $this->chargerUnavailableMessage($charger->status)
                    );
            }

            // Cek kendaraan milik pengguna
            $vehicle = Auth::user()
                ->vehicles()
                ->where('id_vehicle', $validated['id_vehicle'])
                ->first();

            if (!$vehicle) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Kendaraan tidak ditemukan.'
                    );
            }

            // Cek tipe konektor
            if (
                strtolower(trim($vehicle->tipe_konektor)) !==
                strtolower(trim($charger->tipe_konektor))
            ) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Tipe konektor kendaraan tidak sesuai dengan charger.'
                    );
            }

            // Cek tarif
            $tariff = Tariff::where(
                    'id_location',
                    $charger->id_location
                )
                ->where('status', 'aktif')
                ->first();

            if (!$tariff) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Tarif charging untuk station ini belum tersedia.'
                    );
            }

            // Buat sesi charging
            $session = ChargingSession::create([
                'id_user' => Auth::user()->id_user,
                'id_vehicle' => $vehicle->id_vehicle,
                'id_charger' => $charger->id_charger,
                'id_tariff' => $tariff->id_tariff,
                'waktu_mulai' => now(),
                'energi_kwh' => 0,
                'durasi_menit' => 0,
                'total_biaya' => 0,
                'status' => 'berlangsung',
            ]);

            // Ubah status charger
            $charger->update([
                'status' => 'digunakan',
            ]);

            return redirect()
                ->route('charging.monitor', $session->id_session)
                ->with(
                    'success',
                    'Sesi charging berhasil dimulai.'
                );
        });
    }


    // =========================================================
    // 3. MONITORING CHARGING
    // =========================================================

    public function monitor(ChargingSession $session)
    {
        if (
            $session->id_user !== Auth::user()->id_user
        ) {
            abort(
                403,
                'Anda tidak memiliki akses ke sesi charging ini.'
            );
        }

        $session->load([
            'charger',
            'vehicle',
            'tariff',
        ]);

        return view(
            'user.charging.monitor',
            compact('session')
        );
    }


    // =========================================================
    // 4. MEMBATALKAN SESI CHARGING
    // =========================================================

    public function cancel(ChargingSession $session)
    {
        $sessionId = $session->id_session;

        return DB::transaction(function () use ($sessionId) {

            // Kunci sesi charging
            $session = ChargingSession::where(
                    'id_session',
                    $sessionId
                )
                ->lockForUpdate()
                ->firstOrFail();

            // Cek kepemilikan sesi
            if (
                $session->id_user !== Auth::user()->id_user
            ) {
                abort(
                    403,
                    'Anda tidak memiliki akses ke sesi ini.'
                );
            }

            // Pastikan sesi masih berlangsung
            if ($session->status !== 'berlangsung') {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Sesi charging sudah tidak berlangsung.'
                    );
            }

            // Ubah status sesi menjadi dibatalkan
            $session->update([
                'waktu_selesai' => now(),
                'status' => 'dibatalkan',
                'energi_kwh' => 0,
                'durasi_menit' => 0,
                'total_biaya' => 0,
            ]);

            // Kembalikan status charger jika masih digunakan
            $charger = Charger::where(
                    'id_charger',
                    $session->id_charger
                )
                ->lockForUpdate()
                ->first();

            if ($charger && $charger->status === 'digunakan') {
                $charger->update([
                    'status' => 'tersedia',
                ]);
            }

            // Buat notifikasi pembatalan charging
            Notification::create([
                'user_id' => Auth::user()->id_user,
                'title' => 'Charging Dibatalkan',
                'message' => 'Sesi pengisian daya kendaraan Anda berhasil dibatalkan.',
                'type' => 'charging',
                'is_read' => false,
            ]);

            // Kembali ke halaman monitoring
            return redirect()
                ->route('charging.monitor', $session->id_session)
                ->with(
                    'success',
                    'Sesi charging berhasil dibatalkan. Notifikasi telah dikirim.'
                );
        });
    }


    // =========================================================
    // 5. MENGHENTIKAN CHARGING
    // =========================================================

    public function stop(ChargingSession $session)
    {
        $sessionId = $session->id_session;

        return DB::transaction(function () use ($sessionId) {

            // Kunci sesi charging
            $session = ChargingSession::where(
                    'id_session',
                    $sessionId
                )
                ->lockForUpdate()
                ->firstOrFail();

            // Cek kepemilikan sesi
            if (
                $session->id_user !== Auth::user()->id_user
            ) {
                abort(
                    403,
                    'Anda tidak memiliki akses ke sesi ini.'
                );
            }

            // Cek status sesi
            if ($session->status !== 'berlangsung') {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Sesi charging sudah tidak berlangsung.'
                    );
            }

            // Ambil data charger
            $charger = Charger::where(
                    'id_charger',
                    $session->id_charger
                )
                ->lockForUpdate()
                ->first();

            if (!$charger) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Data charger tidak ditemukan.'
                    );
            }

            // Ambil data tarif
            $tariff = Tariff::find($session->id_tariff);

            if (!$tariff) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Data tarif charging tidak ditemukan.'
                    );
            }

            // Waktu selesai
            $waktuSelesai = now();

            // Hitung durasi charging
            $waktuMulai = Carbon::parse(
                $session->waktu_mulai
            );

            $elapsedSeconds = max(
                0,
                $waktuMulai->diffInSeconds($waktuSelesai)
            );

            $durasiMenit = max(
                1,
                (int) ceil($elapsedSeconds / 60)
            );

            // Hitung energi
            $dayaKw = (float) $charger->daya_kw;

            $energiKwh = (
                $dayaKw *
                $elapsedSeconds /
                3600
            );

            // Hitung biaya energi
            $hargaPerKwh = (float) $tariff->harga_per_kwh;

            $biayaEnergi = (
                $energiKwh *
                $hargaPerKwh
            );

            // Hitung biaya parkir dan minimum
            $biayaParkir = (float) $tariff->biaya_parkir;

            $biayaMinimum = (float) $tariff->biaya_minimum;

            $totalBiaya = max(
                $biayaMinimum,
                $biayaEnergi + $biayaParkir
            );

            // Simpan hasil charging
            $session->update([
                'waktu_selesai' => $waktuSelesai,
                'energi_kwh' => round($energiKwh, 2),
                'durasi_menit' => $durasiMenit,
                'total_biaya' => round($totalBiaya, 2),
                'status' => 'selesai',
            ]);

            // Kembalikan status charger jika masih digunakan
            if ($charger->status === 'digunakan') {
                $charger->update([
                    'status' => 'tersedia',
                ]);
            }

            return redirect()
                ->route('charging.monitor', $session->id_session)
                ->with(
                    'success',
                    'Charging selesai. Silakan lanjut ke pembayaran.'
                );
        });
    }


    // =========================================================
    // 6. RIWAYAT CHARGING PENGGUNA
    // =========================================================

    public function history()
    {
        $userId = Auth::user()->id_user;

        $sessions = ChargingSession::with([
            'charger',
            'vehicle',
            'tariff',
            'payment',
        ])
        ->where('id_user', $userId)
        ->orderByDesc('waktu_mulai')
        ->get();

        // Ambil station yang sudah pernah diberi ulasan oleh pengguna.
        $reviewedStationIds = StationReview::where('id_user', $userId)
            ->pluck('id_location')
            ->map(fn ($id) => (int) $id)
            ->all();

        // Menentukan sesi yang boleh menampilkan form ulasan.
        $reviewableSessionIds = [];
        $seenStationIds = $reviewedStationIds;

        foreach ($sessions as $session) {

            // Pastikan sesi sudah selesai dan pembayaran berhasil.
            if (
                $session->status !== 'selesai' ||
                !$session->payment ||
                $session->payment->status !== 'berhasil' ||
                !$session->charger
            ) {
                continue;
            }

            $stationId = (int) $session->charger->id_location;

            // Satu pengguna hanya boleh mengulas satu kali per station.
            if (in_array($stationId, $seenStationIds)) {
                continue;
            }

            $reviewableSessionIds[] = (int) $session->id_session;

            // Agar form hanya muncul satu kali untuk station yang sama.
            $seenStationIds[] = $stationId;
        }

        return view(
            'user.charging.history',
            compact('sessions', 'reviewableSessionIds')
        );
    }
}

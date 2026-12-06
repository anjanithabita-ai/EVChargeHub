<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Charger;
use App\Models\ChargingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class OperatorController extends Controller
{
    public function profile()
    {
        $operator = auth()->user();
        return view('operator.profile', compact('operator'));
    }

    public function updateProfile(Request $request)
    {
        $operator = auth()->user();

        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $operator->id_user . ',id_user',
            'email' => 'required|email|max:100|unique:users,email,' . $operator->id_user . ',id_user',
            'nomor_telepon' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $operator->nama = $request->nama;
        $operator->username = $request->username;
        $operator->email = $request->email;
        $operator->nomor_telepon = $request->nomor_telepon;

        if ($request->filled('password')) {
            $operator->password = Hash::make($request->password);
        }

        $operator->save();

        return redirect()->route('operator.profile')->with('success', 'Profil operator berhasil diperbarui.');
    }

    public function stations()
    {
        $stations = Location::with('chargers')->orderBy('nama_lokasi')->paginate(10);
        return view('operator.stations', compact('stations'));
    }

    public function chargers()
    {
        $chargers = Charger::with('location')->orderByDesc('id_charger')->paginate(10);
        return view('operator.chargers', compact('chargers'));
    }

    public function createCharger()
    {
        $locations = Location::orderBy('nama_lokasi')->get(['id_location', 'nama_lokasi', 'status']);
        return view('operator.chargers-create', compact('locations'));
    }

    public function storeCharger(Request $request)
    {
        $request->merge([
            'kode_perangkat' => trim((string) $request->input('kode_perangkat', '')),
        ]);

        $validated = $request->validate([
            'id_location' => ['required', 'integer', Rule::exists('locations', 'id_location')],
            'kode_perangkat' => ['required', 'string', 'max:50', Rule::unique('chargers', 'kode_perangkat')],
            'tipe_konektor' => ['required', 'string', 'max:30', Rule::in(['CCS2', 'CHAdeMO', 'Type 2', 'GB/T'])],
            'daya_kw' => ['required', 'numeric', 'gt:0', 'max:9999.99'],
            'status' => ['required', Rule::in(['tersedia', 'offline', 'rusak'])],
        ]);

        Charger::create($validated);

        return redirect()
            ->route('operator.chargers')
            ->with('success', 'Charger ' . $validated['kode_perangkat'] . ' berhasil ditambahkan.');
    }

    // Fitur 48: monitoring status charger
    public function chargerStatus(Request $request)
    {
        $query = Charger::with('location')->orderBy('id_charger');
        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('kode_perangkat', 'like', "%{$term}%")
                  ->orWhereHas('location', fn ($l) => $l->where('nama_lokasi', 'like', "%{$term}%"));
            });
        }
        if ($request->filled('status') && in_array($request->status, ['tersedia','digunakan','offline','rusak'], true)) {
            $query->where('status', $request->status);
        }
        $chargers = $query->paginate(10)->withQueryString();
        $totals = Charger::selectRaw("
            SUM(status = 'tersedia') as tersedia,
            SUM(status = 'digunakan') as digunakan,
            SUM(status = 'offline') as offline,
            SUM(status = 'rusak') as rusak
        ")->first();

        $totalTersedia = (int) ($totals->tersedia ?? 0);
        $totalDigunakan = (int) ($totals->digunakan ?? 0);
        $totalOffline = (int) ($totals->offline ?? 0);
        $totalRusak = (int) ($totals->rusak ?? 0);

        $statusClass = [
            'tersedia' => 'status-available',
            'digunakan' => 'status-used',
            'offline' => 'status-offline',
            'rusak' => 'status-broken',
        ];

        return view('operator.charger-status', compact(
            'chargers', 'totalTersedia', 'totalDigunakan',
            'totalOffline', 'totalRusak', 'statusClass'
        ));
    }

    // Fitur 48: simpan status baru ke database

    public function updateChargerStatus(Request $request, Charger $charger)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'tersedia',
                    'digunakan',
                    'offline',
                    'rusak'
                ])
            ],
        ]);

        // Status digunakan harus memiliki sesi charging aktif
        if (
            $validated['status'] === 'digunakan' &&
            !$charger->chargingSessions()
                ->where('status', 'berlangsung')
                ->exists()
        ) {
            return back()->withErrors([
                'status' => 'Charger tidak dapat diubah menjadi digunakan karena tidak ada sesi charging yang berlangsung.'
            ])->withInput();
        }

        // Simpan status charger
        $charger->update([
            'status' => $validated['status']
        ]);

        return redirect()
            ->route('operator.charger-status')
            ->with(
                'success',
                'Status charger ' . $charger->kode_perangkat .
                ' berhasil diperbarui.'
            );
    }


    public function sessions()
    {
        $sessions = ChargingSession::with(['user', 'vehicle', 'charger.location'])
            ->orderByDesc('waktu_mulai')->paginate(10);
        return view('operator.sessions', compact('sessions'));
    }

    // Fitur 50: riwayat sesi yang sudah berakhir

    public function history()
    {
        $sessions = ChargingSession::with(['user', 'vehicle', 'charger.location'])
            ->whereIn('status', ['selesai', 'dibatalkan', 'gagal'])
            ->orderByDesc('waktu_mulai')
            ->paginate(15);

        return view('operator.history', compact('sessions'));
    }

    // Fitur 51: ringkasan pemakaian per charger
    public function report(Request $request)
    {
        $period = $request->get('period', 'all');
        $from = $request->get('from');
        $to = $request->get('to');

        $detailSearch = trim((string) $request->get('detail_search', ''));
        $detailLocation = $request->get('detail_location');
        $detailCharger = $request->get('detail_charger');
        $detailStatus = $request->get('detail_status');
        $detailFrom = $request->get('detail_from');
        $detailTo = $request->get('detail_to');
        $detailSort = $request->get('detail_sort', 'desc');

        if (!in_array($detailSort, ['asc', 'desc'], true)) {
            $detailSort = 'desc';
        }

        $allowedDetailStatuses = ['selesai', 'berlangsung', 'dibatalkan', 'gagal'];
        if (!in_array($detailStatus, $allowedDetailStatuses, true)) {
            $detailStatus = null;
        }

        $isValidDate = fn (?string $date): bool => is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1;
        $detailFrom = $isValidDate($detailFrom) ? $detailFrom : null;
        $detailTo = $isValidDate($detailTo) ? $detailTo : null;

        // Filter tanggal diterapkan ke ringkasan dan rincian sesi.
        $dateFilter = function ($query) use ($period, $from, $to) {
            if ($from && $to) {
                return $query->whereBetween('waktu_mulai', [
                    $from . ' 00:00:00',
                    $to . ' 23:59:59'
                ]);
            }

            if ($from) {
                return $query->where('waktu_mulai', '>=', $from . ' 00:00:00');
            }

            if ($to) {
                return $query->where('waktu_mulai', '<=', $to . ' 23:59:59');
            }

            if ($period === 'daily') {
                return $query->whereDate('waktu_mulai', today());
            }

            if ($period === 'weekly') {
                return $query->whereBetween('waktu_mulai', [now()->startOfWeek(), now()->endOfWeek()]);
            }

            if ($period === 'monthly') {
                return $query->whereBetween('waktu_mulai', [now()->startOfMonth(), now()->endOfMonth()]);
            }

            return $query;
        };

        // Ringkasan total penggunaan untuk setiap charger.
        $summary = Charger::with('location')
            ->withCount(['chargingSessions' => $dateFilter])
            ->withSum(['chargingSessions as total_energi_kwh' => $dateFilter], 'energi_kwh')
            ->withSum(['chargingSessions as total_biaya' => $dateFilter], 'total_biaya')
            ->withCount(['chargingSessions as sesi_selesai' => function ($query) use ($dateFilter) {
                $query->where('status', 'selesai');
                $dateFilter($query);
            }])
            ->orderBy('id_charger')
            ->paginate(15)
            ->withQueryString();

        // Rincian setiap sesi: tanggal/jam mulai dan selesai untuk masing-masing charger.
        $sessionQuery = ChargingSession::with([
            'charger.location',
            'user',
            'vehicle'
        ]);
        $dateFilter($sessionQuery);

        if ($detailSearch !== '') {
            $sessionQuery->where(function ($query) use ($detailSearch) {
                $query->whereHas('user', function ($userQuery) use ($detailSearch) {
                    $userQuery->where('nama', 'like', "%{$detailSearch}%");
                })->orWhereHas('charger', function ($chargerQuery) use ($detailSearch) {
                    $chargerQuery->where('kode_perangkat', 'like', "%{$detailSearch}%")
                        ->orWhereHas('location', function ($locationQuery) use ($detailSearch) {
                            $locationQuery->where('nama_lokasi', 'like', "%{$detailSearch}%");
                        });
                });
            });
        }

        if (filled($detailLocation)) {
            $sessionQuery->whereHas('charger', function ($chargerQuery) use ($detailLocation) {
                $chargerQuery->where('id_location', $detailLocation);
            });
        }

        if (filled($detailCharger)) {
            $sessionQuery->where('id_charger', $detailCharger);
        }

        if ($detailStatus !== null) {
            $sessionQuery->where('status', $detailStatus);
        }

        if ($detailFrom !== null) {
            $sessionQuery->where('waktu_mulai', '>=', $detailFrom . ' 00:00:00');
        }

        if ($detailTo !== null) {
            $sessionQuery->where('waktu_mulai', '<=', $detailTo . ' 23:59:59');
        }

        if ($detailSort === 'asc') {
            $sessionQuery->orderBy('waktu_mulai')->orderBy('id_session');
        } else {
            $sessionQuery->orderByDesc('waktu_mulai')->orderByDesc('id_session');
        }

        $sessionDetails = $sessionQuery
            ->paginate(20, ['*'], 'detail_page')
            ->withQueryString();

        $locations = Location::orderBy('nama_lokasi')->get(['id_location', 'nama_lokasi']);
        $chargersList = Charger::with('location:id_location,nama_lokasi')
            ->orderBy('kode_perangkat')
            ->get(['id_charger', 'id_location', 'kode_perangkat']);

        // Kartu ringkasan keseluruhan sesuai periode yang dipilih.
        $base = ChargingSession::query();
        $dateFilter($base);

        $totalSesi = (clone $base)->count();
        $totalSesiSelesai = (clone $base)->where('status', 'selesai')->count();
        $totalPengguna = (clone $base)->distinct('id_user')->count('id_user');
        $totalEnergi = (float) (clone $base)->where('status', 'selesai')->sum('energi_kwh');
        $totalBiaya = (float) (clone $base)->where('status', 'selesai')->sum('total_biaya');

        return view('operator.report', compact(
            'summary',
            'sessionDetails',
            'locations',
            'chargersList',
            'totalSesi',
            'totalSesiSelesai',
            'totalPengguna',
            'totalEnergi',
            'totalBiaya',
            'period',
            'from',
            'to',
            'detailSearch',
            'detailLocation',
            'detailCharger',
            'detailStatus',
            'detailFrom',
            'detailTo',
            'detailSort'
        ));
    }

}

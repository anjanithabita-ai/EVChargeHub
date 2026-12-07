<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Charger;
use App\Models\ChargerReport;
use App\Models\ChargingSession;
use App\Models\Location;
use App\Models\Payment;
use App\Models\StationReview;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AdminPanelController extends Controller
{
    /**
     * Monitor dan kelola status charger.
     */
    public function chargerStatus(Request $request)
    {
        $query = Charger::with('location')->orderBy('id_charger');

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('kode_perangkat', 'like', "%{$term}%")
                    ->orWhereHas('location', fn ($l) => $l->where('nama_lokasi', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('status') && in_array($request->status, ['tersedia', 'digunakan', 'offline', 'rusak'], true)) {
            $query->where('status', $request->status);
        }

        $chargers = $query->paginate(12)->withQueryString();

        $totals = Charger::selectRaw("
            SUM(status = 'tersedia') as tersedia,
            SUM(status = 'digunakan') as digunakan,
            SUM(status = 'offline') as offline,
            SUM(status = 'rusak') as rusak
        ")->first();

        return view('admin.charger-status.index', [
            'chargers' => $chargers,
            'totalTersedia' => (int) ($totals->tersedia ?? 0),
            'totalDigunakan' => (int) ($totals->digunakan ?? 0),
            'totalOffline' => (int) ($totals->offline ?? 0),
            'totalRusak' => (int) ($totals->rusak ?? 0),
        ]);
    }

    /**
     * Memperbarui status charger oleh Admin.
     */
    public function updateChargerStatus(Request $request, Charger $charger)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['tersedia', 'digunakan', 'offline', 'rusak'])],
        ]);

        if (
            $validated['status'] === 'digunakan' &&
            !$charger->chargingSessions()->where('status', 'berlangsung')->exists()
        ) {
            return back()->withErrors([
                'status' => 'Charger tidak dapat diubah menjadi digunakan karena tidak ada sesi charging yang berlangsung.',
            ]);
        }

        $charger->update(['status' => $validated['status']]);

        return redirect()
            ->route('admin.charger-status.index')
            ->with('success', 'Status charger ' . $charger->kode_perangkat . ' berhasil diperbarui.');
    }

    /**
     * Monitor dan kelola status operational station.
     */
    public function stationStatus(Request $request)
    {
        $query = Location::withCount('chargers')->orderBy('nama_lokasi');

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('nama_lokasi', 'like', "%{$term}%")
                    ->orWhere('alamat', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['aktif', 'tutup', 'maintenance'], true)) {
            $query->where('status', $request->status);
        }

        $stations = $query->paginate(12)->withQueryString();

        $totals = Location::selectRaw("
            SUM(status = 'aktif') as aktif,
            SUM(status = 'maintenance') as maintenance,
            SUM(status = 'tutup') as tutup
        ")->first();

        return view('admin.station-status.index', [
            'stations' => $stations,
            'totalAktif' => (int) ($totals->aktif ?? 0),
            'totalMaintenance' => (int) ($totals->maintenance ?? 0),
            'totalTutup' => (int) ($totals->tutup ?? 0),
        ]);
    }

    /**
     * Memperbarui status operasional station oleh Admin.
     */
    public function updateStationStatus(Request $request, Location $station)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['aktif', 'tutup', 'maintenance'])],
        ]);

        $station->update(['status' => $validated['status']]);

        return redirect()
            ->route('admin.station-status.index')
            ->with('success', 'Status station ' . $station->nama_lokasi . ' berhasil diperbarui.');
    }

    /**
     * Kelola daftar akun User (pengemudi).
     */
    public function users(Request $request)
    {
        $query = User::where('role', 'user')->orderByDesc('created_at');

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('nama', 'like', "%{$term}%")
                    ->orWhere('username', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['aktif', 'nonaktif'], true)) {
            $query->where('status_akun', $request->status);
        }

        $users = $query->paginate(12)->withQueryString();
        $totalAktif = User::where('role', 'user')->where('status_akun', 'aktif')->count();
        $totalNonaktif = User::where('role', 'user')->where('status_akun', 'nonaktif')->count();

        return view('admin.users.index', compact('users', 'totalAktif', 'totalNonaktif'));
    }

    /**
     * Mengubah status aktif/nonaktif akun User.
     */
    public function toggleUserStatus(Request $request, User $user)
    {
        abort_unless($user->role === 'user', 404);

        $validated = $request->validate([
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $user->update(['status_akun' => $validated['status_akun']]);

        return back()->with('success', 'Status akun user ' . $user->nama . ' berhasil diperbarui.');
    }

    /**
     * Kelola daftar akun Operator.
     */
    public function operators(Request $request)
    {
        $query = User::where('role', 'operator')->orderByDesc('created_at');

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('nama', 'like', "%{$term}%")
                    ->orWhere('username', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['aktif', 'nonaktif'], true)) {
            $query->where('status_akun', $request->status);
        }

        $operators = $query->paginate(12)->withQueryString();
        $totalAktif = User::where('role', 'operator')->where('status_akun', 'aktif')->count();
        $totalNonaktif = User::where('role', 'operator')->where('status_akun', 'nonaktif')->count();

        return view('admin.operators.index', compact('operators', 'totalAktif', 'totalNonaktif'));
    }

    /**
     * Menambahkan akun Operator baru.
     */
    public function storeOperator(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nomor_telepon' => $validated['nomor_telepon'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'operator',
            'status_akun' => 'aktif',
        ]);

        return redirect()
            ->route('admin.operators.index')
            ->with('success', 'Akun operator baru berhasil ditambahkan.');
    }

    /**
     * Mengubah status aktif/nonaktif akun Operator.
     */
    public function toggleOperatorStatus(Request $request, User $user)
    {
        abort_unless($user->role === 'operator', 404);

        $validated = $request->validate([
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $user->update(['status_akun' => $validated['status_akun']]);

        return back()->with('success', 'Status operator ' . $user->nama . ' berhasil diperbarui.');
    }

    /**
     * Kelola Role dan Hak Akses akun.
     */
    public function roles(Request $request)
    {
        $query = User::orderBy('nama');

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('nama', 'like', "%{$term}%")
                    ->orWhere('username', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['admin', 'operator', 'user'], true)) {
            $query->where('role', $request->role);
        }

        $accounts = $query->paginate(12)->withQueryString();

        $roleCounts = [
            'admin' => User::where('role', 'admin')->count(),
            'operator' => User::where('role', 'operator')->count(),
            'user' => User::where('role', 'user')->count(),
        ];

        return view('admin.roles.index', compact('accounts', 'roleCounts'));
    }

    /**
     * Mengubah role akun oleh Admin.
     */
    public function updateRole(Request $request, User $user)
    {
        if ($user->id_user === auth()->user()->id_user) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'operator', 'user'])],
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Role akun ' . $user->nama . ' berhasil diperbarui menjadi ' . strtoupper($validated['role']) . '.');
    }

    /**
     * Menampilkan Audit Log Sistem dari aktivitas tabel utama.
     */
    public function auditLogs(Request $request)
    {
        $category = $request->input('category', 'all');
        $search = trim((string) $request->input('search', ''));

        $logs = collect();

        ChargingSession::with(['user', 'charger'])
            ->latest('updated_at')
            ->limit(20)
            ->get()
            ->each(function ($session) use ($logs) {
                $logs->push([
                    'time' => $session->updated_at ?? $session->created_at ?? $session->waktu_mulai,
                    'category' => 'charging',
                    'actor' => $session->user?->nama ?? 'Pengguna',
                    'action' => 'Sesi Charging #' . $session->id_session . ' (' . ucfirst($session->status) . ')',
                    'detail' => 'Charger ' . ($session->charger?->kode_perangkat ?? '-') . ' • ' . number_format((float) $session->energi_kwh, 2, ',', '.') . ' kWh',
                ]);
            });

        Payment::with('session.user')
            ->latest('created_at')
            ->limit(20)
            ->get()
            ->each(function ($payment) use ($logs) {
                $logs->push([
                    'time' => $payment->waktu_pembayaran ?? $payment->created_at,
                    'category' => 'pembayaran',
                    'actor' => $payment->session?->user?->nama ?? 'Pengguna',
                    'action' => 'Pembayaran #' . $payment->id_payment . ' (' . ucfirst($payment->status) . ')',
                    'detail' => strtoupper((string) $payment->metode) . ' • Rp ' . number_format((float) $payment->jumlah, 0, ',', '.'),
                ]);
            });

        if (Schema::hasTable('wallet_transactions')) {
            WalletTransaction::with('user')
                ->latest('created_at')
                ->limit(15)
                ->get()
                ->each(function ($trx) use ($logs) {
                    $logs->push([
                        'time' => $trx->created_at,
                        'category' => 'dompet',
                        'actor' => $trx->user?->nama ?? 'Pengguna',
                        'action' => 'Transaksi Dompet (' . ucfirst($trx->type) . ')',
                        'detail' => ($trx->description ?? '-') . ' • Rp ' . number_format((float) $trx->amount, 0, ',', '.'),
                    ]);
                });
        }

        if (Schema::hasTable('charger_reports')) {
            ChargerReport::with(['user', 'charger'])
                ->latest('updated_at')
                ->limit(15)
                ->get()
                ->each(function ($report) use ($logs) {
                    $logs->push([
                        'time' => $report->updated_at ?? $report->created_at,
                        'category' => 'gangguan',
                        'actor' => $report->user?->nama ?? 'Pengguna',
                        'action' => 'Laporan Gangguan #' . $report->id_report . ' (' . ucfirst($report->status) . ')',
                        'detail' => ($report->charger?->kode_perangkat ?? '-') . ' • ' . $report->kategori,
                    ]);
                });
        }

        User::latest('updated_at')
            ->limit(15)
            ->get()
            ->each(function ($user) use ($logs) {
                $logs->push([
                    'time' => $user->updated_at ?? $user->created_at,
                    'category' => 'akun',
                    'actor' => $user->nama,
                    'action' => 'Aktivitas Akun (' . strtoupper($user->role) . ')',
                    'detail' => $user->email . ' • Status: ' . ucfirst($user->status_akun ?? 'aktif'),
                ]);
            });

        if ($category !== 'all') {
            $logs = $logs->where('category', $category);
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $logs = $logs->filter(function ($item) use ($needle) {
                return str_contains(mb_strtolower($item['actor']), $needle)
                    || str_contains(mb_strtolower($item['action']), $needle)
                    || str_contains(mb_strtolower($item['detail']), $needle);
            });
        }

        $logs = $logs
            ->sortByDesc(fn ($item) => $item['time'] ? strtotime((string) $item['time']) : 0)
            ->values()
            ->take(50);

        return view('admin.audit-logs.index', compact('logs', 'category', 'search'));
    }

    /**
     * Kelola Rating dan Ulasan pengguna.
     */
    public function reviews(Request $request)
    {
        $query = StationReview::with(['station', 'user'])->latest();

        if ($request->filled('station')) {
            $query->where('id_location', $request->station);
        }

        if ($request->filled('rating') && in_array((int) $request->rating, [1, 2, 3, 4, 5], true)) {
            $query->where('rating', (int) $request->rating);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('ulasan', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$term}%"))
                    ->orWhereHas('station', fn ($s) => $s->where('nama_lokasi', 'like', "%{$term}%"));
            });
        }

        $reviews = $query->paginate(12)->withQueryString();
        $stations = Location::orderBy('nama_lokasi')->get(['id_location', 'nama_lokasi']);
        $totalReviews = StationReview::count();
        $averageRating = (float) (StationReview::avg('rating') ?? 0);

        return view('admin.reviews.index', compact('reviews', 'stations', 'totalReviews', 'averageRating'));
    }

    /**
     * Menghapus ulasan yang tidak sesuai.
     */
    public function destroyReview(StationReview $review)
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Rating dan ulasan berhasil dihapus.');
    }
}

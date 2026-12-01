<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\StationReview;
use App\Models\ChargingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::with('chargers')
            ->orderBy('nama_lokasi', 'asc');

        // Pencarian nama atau alamat station
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lokasi', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Filter status station
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tipe konektor charger
        if ($request->filled('tipe_konektor')) {
            $tipeKonektor = $request->tipe_konektor;

            $query->whereHas('chargers', function ($q) use ($tipeKonektor) {
                $q->where('tipe_konektor', $tipeKonektor);
            });
        }

        $locations = $query->get();

        return view('user.stations.index', compact('locations'));
    }

    public function show($id_location)
    {
        // Ambil data station, charger, dan ulasan pengguna
        $location = Location::with([
            'chargers',
            'reviews.user'
        ])->findOrFail($id_location);

        // Hitung jumlah seluruh charger
        $totalCharger = $location->chargers->count();

        // Hitung charger tersedia
        $chargerTersedia = $location->chargers
            ->where('status', 'tersedia')
            ->count();

        // Hitung charger sedang digunakan
        $chargerDigunakan = $location->chargers
            ->where('status', 'digunakan')
            ->count();

        // Hitung charger offline
        $chargerOffline = $location->chargers
            ->where('status', 'offline')
            ->count();

        // Hitung charger rusak
        $chargerRusak = $location->chargers
            ->where('status', 'rusak')
            ->count();

        // Periksa apakah pengguna memiliki sesi charging
        // yang sudah selesai dan pembayarannya berhasil
        $hasCompletedPayment = ChargingSession::where(
            'id_user',
            Auth::id()
        )
            ->whereHas('charger', function ($query) use ($id_location) {
                $query->where('id_location', $id_location);
            })
            ->where('status', 'selesai')
            ->whereHas('payment', function ($query) {
                $query->where('status', 'berhasil');
            })
            ->exists();

        // Periksa apakah pengguna sudah memberikan ulasan
        // Menggunakan id_station sesuai struktur tabel database
        $alreadyReviewed = StationReview::where(
            'id_location',
            $id_location
        )
            ->where('id_user', Auth::id())
            ->exists();

        // Form rating hanya muncul jika:
        // 1. Charging sudah selesai
        // 2. Pembayaran berhasil
        // 3. Pengguna belum pernah memberikan ulasan
        $canReview = $hasCompletedPayment && !$alreadyReviewed;

        return view('user.stations.show', compact(
            'canReview',
            'location',
            'totalCharger',
            'chargerTersedia',
            'chargerDigunakan',
            'chargerOffline',
            'chargerRusak'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\StationReview;
use App\Models\ChargingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StationReviewController extends Controller
{
    public function store(Request $request, $id_station)
    {
        $userId = Auth::id();

        // Cek apakah pengguna sudah menyelesaikan charging
        // dan pembayaran berhasil pada station tersebut.
        $eligibleSession = ChargingSession::where('id_user', $userId)
            ->whereHas('charger', function ($query) use ($id_station) {
                $query->where('id_location', $id_station);
            })
            ->where('status', 'selesai')
            ->whereHas('payment', function ($query) {
                $query->where('status', 'berhasil');
            })
            ->exists();

        if (!$eligibleSession) {
            return back()->withErrors([
                'rating' => 'Anda hanya dapat memberikan rating setelah charging selesai dan pembayaran berhasil.'
            ]);
        }

        // Cek apakah pengguna sudah pernah memberikan rating.
        $alreadyReviewed = StationReview::where('id_location', $id_station)
            ->where('id_user', $userId)
            ->exists();

        if ($alreadyReviewed) {
            return back()->withErrors([
                'rating' => 'Anda sudah memberikan rating untuk station ini.'
            ]);
        }

        // Validasi input.
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:1000',
        ]);

        // Simpan rating dan ulasan.
        StationReview::create([
            'id_location' => $id_station,
            'id_user' => $userId,
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return back()->with(
            'success',
            'Terima kasih! Rating dan ulasan Anda berhasil dikirim.'
        );
    }
}

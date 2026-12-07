<?php

namespace App\Http\Controllers;

use App\Models\StationReview;
use App\Models\ChargingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StationReviewController extends Controller
{
    public function store(Request $request, $id_station)
    {
        $validated = $request->validate([
            'id_session' => [
                'required',
                'integer',
                'exists:charging_sessions,id_session'
            ],

            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5'
            ],

            'ulasan' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        $session = ChargingSession::query()
            ->join(
                'chargers',
                'charging_sessions.id_charger',
                '=',
                'chargers.id_charger'
            )
            ->where(
                'charging_sessions.id_session',
                $validated['id_session']
            )
            ->where(
                'charging_sessions.id_user',
                Auth::id()
            )
            ->where(
                'charging_sessions.status',
                'selesai'
            )
            ->where(
                'chargers.id_location',
                $id_station
            )
            ->select('charging_sessions.*')
            ->first();

        if (!$session) {
            return back()->with(
                'error',
                'Sesi charging tidak valid atau belum selesai.'
            );
        }

        StationReview::updateOrCreate(
            [
                'id_session' => $session->id_session,
            ],
            [
                'id_user' => Auth::id(),
                'id_location' => $id_station,
                'rating' => $validated['rating'],
                'komentar' => $validated['ulasan'] ?? null,
            ]
        );

        return back()->with(
            'success',
            'Rating dan ulasan berhasil disimpan.'
        );
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\StationReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = StationReview::with([
            'user',
            'location',
            'session',
        ]);

        // Filter berdasarkan Charging Station
        if ($request->filled('station')) {
            $query->where(
                'id_location',
                $request->station
            );
        }

        // Filter berdasarkan status balasan
        if ($request->reply_status === 'unanswered') {
            $query->whereNull('balasan_admin');
        } elseif ($request->reply_status === 'replied') {
            $query->whereNotNull('balasan_admin');
        }

        // Statistik mengikuti filter station
        $statisticsQuery = StationReview::query();

        if ($request->filled('station')) {
            $statisticsQuery->where(
                'id_location',
                $request->station
            );
        }

        $totalReviews = (clone $statisticsQuery)->count();

        $averageRating = (clone $statisticsQuery)
            ->avg('rating');

        $unansweredReviews = (clone $statisticsQuery)
            ->whereNull('balasan_admin')
            ->count();

        $reviews = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $stations = \App\Models\Location::orderBy(
            'nama_lokasi'
        )->get();

        return view('admin.reviews.index', compact(
            'reviews',
            'stations',
            'totalReviews',
            'averageRating',
            'unansweredReviews'
        ));
    }

    public function reply(Request $request, $id)
    {
        $validated = $request->validate([
            'balasan_admin' => [
                'required',
                'string',
                'max:2000'
            ],
        ]);

        $review = StationReview::findOrFail($id);

        $review->update([
            'balasan_admin' => $validated['balasan_admin'],
            'dibalas_pada' => now(),
        ]);

        return redirect()
            ->route('admin.reviews.index', $request->only([
                'station',
                'reply_status',
                'page',
            ]))
            ->with(
                'success',
                'Balasan berhasil dikirim.'
            );
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Charger;
use App\Models\ChargerReport;
use App\Models\ChargingSession;
use App\Models\Location;
use App\Models\Payment;
use App\Models\StationReview;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalOperators = User::where('role', 'operator')->count();
        $totalLocations = Location::count();
        $totalChargers = Charger::count();
        $totalSessions = ChargingSession::count();
        $totalPayments = Payment::count();
        $totalRevenue = (float) Payment::where('status', 'berhasil')->sum('jumlah');
        $totalReports = ChargerReport::count();
        $totalReviews = StationReview::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalOperators',
            'totalLocations',
            'totalChargers',
            'totalSessions',
            'totalPayments',
            'totalRevenue',
            'totalReports',
            'totalReviews'
        ));
    }
}
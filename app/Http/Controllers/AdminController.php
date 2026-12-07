<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $db = DB::connection();

        $totalUsers = $db->table('users')
            ->where('role', 'user')
            ->count();

        $totalLocations = $db->table('locations')->count();

        $totalChargers = $db->table('chargers')->count();

        $totalSessions = $db->table('charging_sessions')->count();

        $totalPayments = $db->table('payments')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalLocations',
            'totalChargers',
            'totalSessions',
            'totalPayments'
        ));
    }
}

<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AdminPanelController;
use App\Http\Controllers\Admin\MonitoringChargingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TariffController;
use App\Http\Controllers\Admin\PaymentManagementController;
use App\Http\Controllers\ChargerController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\StationManagementController;
use App\Http\Controllers\ChargingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StationReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OperatorDashboardController;
use App\Http\Controllers\OperatorController;
use App\Models\Notification;
use App\Http\Controllers\ChargerReportController;
use App\Http\Controllers\OperatorChargerReportController;



// =====================================================
// HALAMAN UTAMA
// =====================================================

Route::get('/', function () {
    return view('welcome');
})->name('home');


// =====================================================
// AUTHENTICATION
// =====================================================

// Halaman Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Proses Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Halaman Register
Route::get('/register', [RegisterController::class, 'showRegister'])
    ->name('register');

// Proses Register
Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process');


// =====================================================
// FORGOT & RESET PASSWORD
// =====================================================

// Halaman Lupa Password
Route::get(
    '/forgot-password',
    [ForgotPasswordController::class, 'showForgotPassword']
)->name('password.request');

// Kirim Link Reset Password
Route::post(
    '/forgot-password',
    [ForgotPasswordController::class, 'sendResetLink']
)->name('password.email');

// Halaman Reset Password
Route::get(
    '/reset-password/{token}',
    [ResetPasswordController::class, 'showResetPassword']
)->name('password.reset');

// Proses Reset Password
Route::post(
    '/reset-password',
    [ResetPasswordController::class, 'resetPassword']
)->name('password.update');


// =====================================================
// ADMIN
// =====================================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // DASHBOARD ADMIN
    Route::get(
        '/admin/dashboard',
        [AdminController::class, 'index']
    )->name('admin.dashboard');

        // DAFTAR PEMBAYARAN ADMIN
    Route::get(
        '/admin/payments',
        [PaymentManagementController::class, 'index']
    )->name('admin.payments.index');


    // PEMBAYARAN DAN REFUND
    Route::get(
        '/admin/payments/refunds',
        [PaymentController::class, 'adminRefunds']
    )->name('admin.payments.refunds');

    Route::post(
        '/admin/payments/{payment}/refund',
        [PaymentController::class, 'refundByAdmin']
    )->name('admin.payments.refund');


    // -------------------------------------------------
    // CRUD CHARGING STATION ADMIN
    // -------------------------------------------------

    Route::get(
        '/admin/stations',
        [StationManagementController::class, 'index']
    )->name('admin.stations.index');

    Route::get(
        '/admin/stations/create',
        [StationManagementController::class, 'create']
    )->name('admin.stations.create');

    Route::post(
        '/admin/stations',
        [StationManagementController::class, 'store']
    )->name('admin.stations.store');

    Route::get(
        '/admin/stations/{station}/edit',
        [StationManagementController::class, 'edit']
    )->name('admin.stations.edit');

    Route::put(
        '/admin/stations/{station}',
        [StationManagementController::class, 'update']
    )->name('admin.stations.update');

    Route::delete(
        '/admin/stations/{station}',
        [StationManagementController::class, 'destroy']
    )->name('admin.stations.destroy');


    // DAFTAR CHARGER ADMIN
    Route::get(
        '/admin/chargers',
        [ChargerController::class, 'index']
    )->name('admin.chargers.index');

    // MONITOR & KELOLA STATUS CHARGER ADMIN
    Route::get(
        '/admin/charger-status',
        [AdminPanelController::class, 'chargerStatus']
    )->name('admin.charger-status.index');

    Route::patch(
        '/admin/chargers/{charger}/status',
        [AdminPanelController::class, 'updateChargerStatus']
    )->name('admin.chargers.status');

    // KELOLA STATUS STATION ADMIN
    Route::get(
        '/admin/station-status',
        [AdminPanelController::class, 'stationStatus']
    )->name('admin.station-status.index');

    Route::patch(
        '/admin/stations/{station}/status',
        [AdminPanelController::class, 'updateStationStatus']
    )->name('admin.stations.status');


    // -------------------------------------------------
    // MONITORING CHARGING ADMIN
    // -------------------------------------------------

    Route::get(
        '/admin/monitoring',
        [MonitoringChargingController::class, 'index']
    )->name('admin.monitoring.index');

    // -------------------------------------------------
    // LAPORAN ADMIN
    // -------------------------------------------------

    Route::get(
        '/admin/reports',
        [ReportController::class, 'index']
    )->name('admin.reports.index');

        // -------------------------------------------------
    // MANAJEMEN TARIF ADMIN
    // -------------------------------------------------

    Route::get('/admin/tariffs', [TariffController::class, 'index'])
        ->name('admin.tariffs.index');

    Route::get('/admin/tariffs/create', [TariffController::class, 'create'])
        ->name('admin.tariffs.create');

    Route::post('/admin/tariffs', [TariffController::class, 'store'])
        ->name('admin.tariffs.store');

    Route::get('/admin/tariffs/{id}/edit', [TariffController::class, 'edit'])
        ->name('admin.tariffs.edit');

    Route::put('/admin/tariffs/{id}', [TariffController::class, 'update'])
        ->name('admin.tariffs.update');

    // -------------------------------------------------
    // USER, OPERATOR, HAK AKSES, AUDIT LOG, & FEEDBACK
    // -------------------------------------------------

    Route::get('/admin/users', [AdminPanelController::class, 'users'])
        ->name('admin.users.index');
    Route::patch('/admin/users/{user}/status', [AdminPanelController::class, 'toggleUserStatus'])
        ->name('admin.users.status');

    Route::get('/admin/operators', [AdminPanelController::class, 'operators'])
        ->name('admin.operators.index');
    Route::post('/admin/operators', [AdminPanelController::class, 'storeOperator'])
        ->name('admin.operators.store');
    Route::patch('/admin/operators/{user}/status', [AdminPanelController::class, 'toggleOperatorStatus'])
        ->name('admin.operators.status');

    Route::get('/admin/roles', [AdminPanelController::class, 'roles'])
        ->name('admin.roles.index');
    Route::patch('/admin/roles/{user}', [AdminPanelController::class, 'updateRole'])
        ->name('admin.roles.update');

    Route::get('/admin/audit-logs', [AdminPanelController::class, 'auditLogs'])
        ->name('admin.audit-logs.index');

    Route::get('/admin/reviews', [AdminPanelController::class, 'reviews'])
        ->name('admin.reviews.index');
    Route::delete('/admin/reviews/{review}', [AdminPanelController::class, 'destroyReview'])
        ->name('admin.reviews.destroy');

});


// =====================================================
// USER / PENGEMUDI
// =====================================================

Route::middleware(['auth', 'role:user'])->group(function () {

    // -------------------------------------------------
    // DASHBOARD USER
    // -------------------------------------------------

    Route::get('/user/dashboard', function () {

        $userId = auth()->user()->id_user;

        // Ambil maksimal 5 notifikasi terbaru
        $notifications = Notification::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // Hitung notifikasi yang belum dibaca
        $unreadNotifications = Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        return view(
            'user.dashboard',
            compact(
                'notifications',
                'unreadNotifications'
            )
        );

    })->name('user.dashboard');


    // -------------------------------------------------
    // KENDARAAN
    // -------------------------------------------------

    Route::resource(
        '/user/vehicles',
        VehicleController::class
    )->names('vehicles');


    // -------------------------------------------------
    // PROFILE USER
    // -------------------------------------------------

    Route::get(
        '/user/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::put(
        '/user/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::post(
        '/user/profile/photo',
        [ProfileController::class, 'updatePhoto']
    )->name('profile.photo.update');


    Route::get('/profile', function () {

        $user = Auth::user();

        return view(
            'user.profile',
            compact('user')
        );

    })->name('profile');


    // -------------------------------------------------
    // CHARGING STATION USER
    // -------------------------------------------------

    Route::get(
        '/user/stations',
        [StationController::class, 'index']
    )->name('stations.index');

    Route::get(
        '/user/stations/{id}',
        [StationController::class, 'show']
    )->name('stations.show');


    // -------------------------------------------------
    // RATING & REVIEW STATION
    // -------------------------------------------------

    Route::post(
        '/user/stations/{id_station}/reviews',
        [StationReviewController::class, 'store']
    )->name('station.reviews.store');


    // -------------------------------------------------
    // CHARGING
    // -------------------------------------------------

    Route::get(
        '/user/charging/{charger}/create',
        [ChargingController::class, 'create']
    )->name('charging.create');

    Route::post(
        '/user/charging/{charger}/start',
        [ChargingController::class, 'start']
    )->name('charging.start');

    Route::get(
        '/user/charging/{session}/monitor',
        [ChargingController::class, 'monitor']
    )->name('charging.monitor');

    Route::post(
        '/user/charging/{session}/stop',
        [ChargingController::class, 'stop']
    )->name('charging.stop');

    Route::post(
        '/user/charging/{session}/cancel',
        [ChargingController::class, 'cancel']
    )->name('charging.cancel');

    Route::get(
        '/user/history',
        [ChargingController::class, 'history']
    )->name('charging.history');


    // -------------------------------------------------
    // WALLET
    // -------------------------------------------------

    Route::get(
        '/user/wallet',
        [PaymentController::class, 'wallet']
    )->name('user.wallet');

    Route::post(
        '/user/wallet/top-up',
        [PaymentController::class, 'topUp']
    )->name('user.wallet.topup');


    // -------------------------------------------------
    // PEMBAYARAN
    // -------------------------------------------------

    Route::get(
        '/user/payment/{session}/create',
        [PaymentController::class, 'create']
    )->name('payment.create');

    Route::post(
        '/user/payment/{session}/process',
        [PaymentController::class, 'process']
    )->name('payment.process');

    Route::get(
        '/user/payment/{payment}/verify',
        [PaymentController::class, 'verify']
    )->name('payment.verify');

    Route::post(
        '/user/payment/{payment}/confirm',
        [PaymentController::class, 'confirm']
    )->name('payment.confirm');

    Route::get(
        '/user/payment/{payment}/status',
        [PaymentController::class, 'status']
    )->name('payment.status');

    Route::get(
        '/user/payment/{payment}/waiting',
        [PaymentController::class, 'waiting']
    )->name('payment.waiting');

    Route::post(
        '/user/payment/{payment}/fail',
        [PaymentController::class, 'fail']
    )->name('payment.fail');

    Route::post(
        '/user/payment/{payment}/complete',
        [PaymentController::class, 'complete']
    )->name('payment.complete');

    Route::get(
        '/user/payment/{payment}/invoice',
        [PaymentController::class, 'invoice']
    )->name('payment.invoice');


    // -------------------------------------------------
    // NOTIFICATIONS
    // -------------------------------------------------

    // Menampilkan semua notifikasi
    Route::get(
        '/user/notifications',
        [NotificationController::class, 'index']
    )->name('notifications.index');

    // Menandai semua notifikasi sebagai dibaca
    Route::post(
        '/user/notifications/read',
        [NotificationController::class, 'markAsRead']
    )->name('notifications.read');

    // Menandai satu notifikasi sebagai dibaca
    Route::post(
        '/user/notifications/{notification}/read',
        [NotificationController::class, 'read']
    )->name('notifications.read.one');


    // -------------------------------------------------
    // PELAPORAN CHARGER USER
    // -------------------------------------------------

    // Menampilkan daftar laporan milik pengguna
    Route::get(
        '/user/charger-reports',
        [ChargerReportController::class, 'index']
    )->name('charger-reports.index');

    // Menampilkan form laporan charger
    Route::get(
        '/user/charger-reports/create',
        [ChargerReportController::class, 'create']
    )->name('charger-reports.create');

    // Menyimpan laporan charger
    Route::post(
        '/user/charger-reports',
        [ChargerReportController::class, 'store']
    )->name('charger-reports.store');

});


// =====================================================
// OPERATOR
// =====================================================

Route::middleware(['auth', 'role:operator'])->group(function () {

    // -------------------------------------------------
    // KELOLA PROFIL OPERATOR
    // -------------------------------------------------

    Route::get(
        '/operator/profile',
        [OperatorController::class, 'profile']
    )->name('operator.profile');

    Route::put(
        '/operator/profile',
        [OperatorController::class, 'updateProfile']
    )->name('operator.profile.update');


    // -------------------------------------------------
    // DASHBOARD OPERATOR
    // -------------------------------------------------

    Route::get(
        '/operator/dashboard',
        [OperatorDashboardController::class, 'index']
    )->name('operator.dashboard');


    // -------------------------------------------------
    // DAFTAR CHARGING STATION OPERATOR
    // -------------------------------------------------

    Route::get(
        '/operator/stations',
        [OperatorController::class, 'stations']
    )->name('operator.stations');


    // -------------------------------------------------
    // CRUD CHARGING STATION OPERATOR
    // -------------------------------------------------

    Route::get(
        '/operator/stations/create',
        [StationManagementController::class, 'create']
    )->name('operator.stations.create');

    Route::post(
        '/operator/stations',
        [StationManagementController::class, 'store']
    )->name('operator.stations.store');

    Route::get(
        '/operator/stations/{station}/edit',
        [StationManagementController::class, 'edit']
    )->name('operator.stations.edit');

    Route::put(
        '/operator/stations/{station}',
        [StationManagementController::class, 'update']
    )->name('operator.stations.update');

    Route::delete(
        '/operator/stations/{station}',
        [StationManagementController::class, 'destroy']
    )->name('operator.stations.destroy');


    // -------------------------------------------------
    // DAFTAR CHARGER OPERATOR
    // -------------------------------------------------

    Route::get(
        '/operator/chargers',
        [OperatorController::class, 'chargers']
    )->name('operator.chargers');

    Route::get(
        '/operator/chargers/create',
        [OperatorController::class, 'createCharger']
    )->name('operator.chargers.create');

    Route::post(
        '/operator/chargers',
        [OperatorController::class, 'storeCharger']
    )->name('operator.chargers.store');


    // -------------------------------------------------
    // MONITOR STATUS CHARGER
    // -------------------------------------------------

    Route::get(
        '/operator/charger-status',
        [OperatorController::class, 'chargerStatus']
    )->name('operator.charger-status');


    // -------------------------------------------------
    // UPDATE STATUS CHARGER
    // -------------------------------------------------

    Route::patch(
        '/operator/chargers/{charger}/status',
        [OperatorController::class, 'updateChargerStatus']
    )->name('operator.chargers.status');


    // -------------------------------------------------
    // MONITOR SESI CHARGING
    // -------------------------------------------------

    Route::get(
        '/operator/sessions',
        [OperatorController::class, 'sessions']
    )->name('operator.sessions');


    // -------------------------------------------------
    // RIWAYAT SESI CHARGING
    // -------------------------------------------------

    Route::get(
        '/operator/history',
        [OperatorController::class, 'history']
    )->name('operator.history');


    // -------------------------------------------------
    // LAPORAN PENGGUNAAN CHARGER
    // -------------------------------------------------

    Route::get(
        '/operator/report',
        [OperatorController::class, 'report']
    )->name('operator.report');


    // -------------------------------------------------
    // LAPORAN CHARGER OPERATOR
    // -------------------------------------------------

    Route::get(
        '/operator/charger-reports',
        [OperatorChargerReportController::class, 'index']
    )->name('operator.charger-reports.index');

    Route::patch(
        '/operator/charger-reports/{report}',
        [OperatorChargerReportController::class, 'update']
    )->name('operator.charger-reports.update');

});


// =====================================================
// SELESAI
// =====================================================

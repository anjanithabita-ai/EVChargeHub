<?php

namespace App\Http\Controllers;

use App\Models\ChargingSession;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\WalletTransaction;
use Illuminate\Support\Str;
use App\Models\StationReview;

class PaymentController extends Controller
{
    // =========================================================
    // 19. HALAMAN PILIH METODE PEMBAYARAN
    // =========================================================

    public function create(ChargingSession $session)
    {
        // Cek apakah session milik user yang login
        $this->checkSessionOwner($session);

        // Pembayaran hanya dapat dilakukan setelah charging selesai
        if ($session->status !== 'selesai') {
            return back()->with(
                'error',
                'Pembayaran hanya dapat dilakukan setelah charging selesai.'
            );
        }

        // Ambil payment yang sudah ada
        $session->load('payment');

        if ($session->payment) {

            // Jika pembayaran sudah berhasil
            if ($session->payment->status === 'berhasil') {
                return redirect()->route(
                    'payment.invoice',
                    $session->payment->id_payment
                );
            }

            // Jika pembayaran masih pending
            if ($session->payment->status === 'pending') {

                // Periksa apakah pembayaran sudah melewati 15 menit
                $batasWaktu = $session->payment->created_at
                    ->copy()
                    ->addMinutes(15);

                if (now()->greaterThanOrEqualTo($batasWaktu)) {

                    $session->payment->update([
                        'status' => 'gagal',
                    ]);

                    $this->createNotification(
                        $session->payment,
                        'Pembayaran Kadaluarsa',
                        'Pembayaran untuk sesi charging #' .
                        $session->payment->id_session .
                        ' telah melewati batas waktu 15 menit dan dinyatakan gagal.',
                        'payment'
                    );

                    return redirect()
                        ->route('payment.create', $session->id_session)
                        ->with(
                            'error',
                            'Waktu pembayaran 15 menit telah habis. Silakan lakukan pembayaran kembali.'
                        );
                }

                return redirect()->route(
                    'payment.waiting',
                    $session->payment->id_payment
                );
            }

            // Jika status gagal, tampilkan halaman pilih metode pembayaran
        }

        // Load data transaksi
        $session->load([
            'charger',
            'vehicle',
            'tariff',
        ]);

        return view(
            'user.payment.create',
            compact('session') + ['saldo' => Auth::user()->saldo]
        );
    }


    // =========================================================
    // 20. PROSES PEMBAYARAN
    // =========================================================

    public function process(
        Request $request,
        ChargingSession $session
    ) {
        // Cek kepemilikan session
        $this->checkSessionOwner($session);

        // Pastikan charging sudah selesai
        if ($session->status !== 'selesai') {
            return back()->with(
                'error',
                'Sesi charging belum selesai.'
            );
        }

        // =====================================================
        // VALIDASI
        // =====================================================

        $validated = $request->validate([
            'metode' => [
                'required',
                'in:virtual_account,card,qr,saldo',
            ],

            'bank_va' => [
                'nullable',
                'required_if:metode,virtual_account',
                'in:bca,bni,bri,mandiri,cimb,permata,bsi,danamon',
            ],

            'card_type' => [
                'nullable',
                'required_if:metode,card',
                'in:visa,mastercard,debit',
            ],
        ]);

        // =====================================================
        // CEK PAYMENT YANG SUDAH ADA
        // =====================================================

        $session->load('payment');

        if ($session->payment) {

            // Jika pembayaran sudah berhasil
            if ($session->payment->status === 'berhasil') {
                return redirect()->route(
                    'payment.invoice',
                    $session->payment->id_payment
                );
            }

            // Jika pembayaran masih pending
            if ($session->payment->status === 'pending') {

                $batasWaktu = $session->payment->created_at
                    ->copy()
                    ->addMinutes(15);

                // Jika sudah kadaluarsa, ubah menjadi gagal
                if (now()->greaterThanOrEqualTo($batasWaktu)) {

                    $session->payment->update([
                        'status' => 'gagal',
                    ]);

                    $this->createNotification(
                        $session->payment,
                        'Pembayaran Kadaluarsa',
                        'Pembayaran untuk sesi charging #' .
                        $session->payment->id_session .
                        ' telah melewati batas waktu 15 menit.',
                        'payment'
                    );

                } else {

                    // Jika belum kadaluarsa, lanjutkan pembayaran yang ada
                    return redirect()->route(
                        'payment.waiting',
                        $session->payment->id_payment
                    );
                }
            }
        }

        // =====================================================
        // DATA BANK
        // =====================================================

        $bankNames = [
            'bca' => 'BCA',
            'bni' => 'BNI',
            'bri' => 'BRI',
            'mandiri' => 'Bank Mandiri',
            'cimb' => 'CIMB Niaga',
            'permata' => 'PermataBank',
            'bsi' => 'Bank Syariah Indonesia',
            'danamon' => 'Bank Danamon',
        ];

        $bankCodes = [
            'bca' => '014',
            'bni' => '009',
            'bri' => '002',
            'mandiri' => '008',
            'cimb' => '022',
            'permata' => '013',
            'bsi' => '451',
            'danamon' => '011',
        ];

        // =====================================================
        // REFERENSI PEMBAYARAN
        // =====================================================

        $referensi = 'SIM-' . strtoupper(
            substr(md5(uniqid()), 0, 13)
        );

        // =====================================================
        // JIKA VIRTUAL ACCOUNT
        // =====================================================

        if ($validated['metode'] === 'virtual_account') {

            $bank = $validated['bank_va'];

            $bankCode = $bankCodes[$bank];

            // Membuat nomor VA setelah tombol Proses Pembayaran ditekan
            $nomorVA =
                '8808' .
                $bankCode .
                str_pad(
                    $session->id_session,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

            // Simpan informasi VA ke referensi gateway
            $referensi =
                'VA|' .
                $bank .
                '|' .
                $bankNames[$bank] .
                '|' .
                $nomorVA;
        }

        // =====================================================
        // JIKA KARTU
        // =====================================================

        if ($validated['metode'] === 'card') {

            $referensi =
                'CARD|' .
                strtoupper($validated['card_type']) .
                '|' .
                'SIM-' .
                strtoupper(substr(md5(uniqid()), 0, 10));
        }

        // =====================================================
        // JIKA QRIS
        // =====================================================

        if ($validated['metode'] === 'qr') {

            $referensi =
                'QRIS|SIM-' .
                strtoupper(substr(md5(uniqid()), 0, 10));
        }

        // =====================================================
        // JIKA SALDO
        // =====================================================

        if ($validated['metode'] === 'saldo') {

            $referensi =
                'SALDO|SIM-' .
                strtoupper(substr(md5(uniqid()), 0, 10));
        }

        // =====================================================
        // PAYMENT
        // =====================================================

        if ($session->payment) {

            // Gunakan kembali pembayaran sebelumnya
            $payment = $session->payment;

            // Atur ulang pembayaran dan waktu kedaluwarsa
            $payment->forceFill([
                'metode' => $validated['metode'],
                'jumlah' => $session->total_biaya,
                'status' => 'pending',
                'waktu_pembayaran' => null,
                'referensi_gateway' => $referensi,
                'created_at' => now(),
            ]);

            $payment->save();

        } else {

            // Buat pembayaran baru
            $payment = Payment::create([
                'id_session' => $session->id_session,
                'metode' => $validated['metode'],
                'jumlah' => $session->total_biaya,
                'status' => 'pending',
                'waktu_pembayaran' => null,
                'referensi_gateway' => $referensi,
                'created_at' => now(),
            ]);
        }

        // =====================================================
        // KE HALAMAN MENUNGGU PEMBAYARAN
        // =====================================================

        return redirect()
            ->route(
                'payment.waiting',
                $payment->id_payment
            )
            ->with(
                'success',
                'Pembayaran berhasil dibuat. Silakan selesaikan pembayaran.'
            );
    }


    // =========================================================
    // 21. HALAMAN MENUNGGU PEMBAYARAN
    // =========================================================

    public function waiting(Payment $payment)
    {
        // Cek pemilik payment
        $this->checkPaymentOwner($payment);

        // Jika pembayaran sudah berhasil
        if ($payment->status === 'berhasil') {
            return redirect()->route(
                'payment.invoice',
                $payment->id_payment
            );
        }

        if ($payment->status === 'refund') {
            return view('user.payment.status', compact('payment'));
        }

        // Jika pembayaran sudah gagal
        if ($payment->status === 'gagal') {

            return redirect()
                ->route(
                    'payment.create',
                    $payment->id_session
                )
                ->with(
                    'error',
                    'Pembayaran gagal. Silakan pilih metode pembayaran kembali.'
                );
        }

        // =====================================================
        // CEK BATAS 15 MENIT
        // =====================================================

        if ($payment->created_at) {

            $batasWaktu = $payment->created_at
                ->copy()
                ->addMinutes(15);

            if (now()->greaterThanOrEqualTo($batasWaktu)) {

                $payment->update([
                    'status' => 'gagal',
                ]);

                // Buat notifikasi
                $this->createNotification(
                    $payment,
                    'Pembayaran Kadaluarsa',
                    'Pembayaran untuk sesi charging #' .
                    $payment->id_session .
                    ' telah melewati batas waktu 15 menit dan dinyatakan gagal.',
                    'payment'
                );

                return redirect()
                    ->route(
                        'payment.create',
                        $payment->id_session
                    )
                    ->with(
                        'error',
                        'Waktu pembayaran 15 menit telah habis. Pembayaran dinyatakan gagal.'
                    );
            }
        }

        // =====================================================
        // LOAD DATA
        // =====================================================

        $payment->load([
            'session.charger',
            'session.vehicle',
            'session.tariff',
        ]);

        // =====================================================
        // AMBIL DATA VA DARI REFERENSI
        // =====================================================

        $vaBank = null;
        $vaBankName = null;
        $vaNumber = null;

        if (
            $payment->metode === 'virtual_account' &&
            str_starts_with(
                $payment->referensi_gateway ?? '',
                'VA|'
            )
        ) {

            $vaData = explode(
                '|',
                $payment->referensi_gateway
            );

            if (count($vaData) >= 4) {

                $vaBank = $vaData[1];

                $vaBankName = $vaData[2];

                $vaNumber = $vaData[3];
            }
        }

        // =====================================================
        // TAMPILKAN HALAMAN WAITING
        // =====================================================

        return view(
            'user.payment.waiting',
            compact(
                'payment',
                'vaBank',
                'vaBankName',
                'vaNumber'
            )
        );
    }





    // =========================================================
    // 22. SELESAIKAN PEMBAYARAN
    // =========================================================

    public function complete(Payment $payment)
    {
        // Cek pemilik
        $this->checkPaymentOwner($payment);

        // Jika sudah berhasil
        if ($payment->status === 'berhasil') {

            return redirect()->route(
                'payment.invoice',
                $payment->id_payment
            );
        }

        // Pembayaran harus pending
        if ($payment->status !== 'pending') {

            return back()->with(
                'error',
                'Pembayaran tidak dapat diproses.'
            );
        }

        // =====================================================
        // CEK 15 MENIT
        // =====================================================

        if ($payment->created_at) {

            $waktuKadaluarsa = $payment->created_at
                ->copy()
                ->addMinutes(15);

            if (now()->greaterThanOrEqualTo($waktuKadaluarsa)) {

                $payment->update([
                    'status' => 'gagal',
                ]);

                $this->createNotification(
                    $payment,
                    'Pembayaran Kadaluarsa',
                    'Pembayaran untuk sesi charging #' .
                    $payment->id_session .
                    ' telah melewati batas waktu 15 menit.',
                    'payment'
                );

                return redirect()
                    ->route(
                        'payment.create',
                        $payment->id_session
                    )
                    ->with(
                        'error',
                        'Waktu pembayaran sudah habis. Pembayaran dinyatakan gagal.'
                    );
            }
        }

        // =====================================================
        // SIMULASI PEMBAYARAN BERHASIL
        // =====================================================

        // Pembayaran saldo dipotong secara atomik agar tidak terjadi saldo minus
        try {
            DB::transaction(function () use ($payment) {
            $payment->loadMissing('session');
            $user = \App\Models\User::where('id_user', $payment->session->id_user)
                ->lockForUpdate()->firstOrFail();

            if ($payment->metode === 'saldo') {
                if ((float) $user->saldo < (float) $payment->jumlah) {
                    throw new \RuntimeException('Saldo tidak mencukupi.');
                }

                $user->saldo = (float) $user->saldo - (float) $payment->jumlah;
                $user->save();

                WalletTransaction::firstOrCreate(
                    ['reference' => 'PAYMENT-' . $payment->id_payment],
                    [
                        'id_user' => $user->id_user,
                        'type' => 'debit',
                        'amount' => $payment->jumlah,
                        'description' => 'Pembayaran charging #' . $payment->id_session,
                    ]
                );
            }

            $payment->update([
                'status' => 'berhasil',
                'waktu_pembayaran' => now(),
            ]);
            });
        } catch (\RuntimeException $e) {
            $payment->update(['status' => 'gagal']);
            return redirect()->route('payment.create', $payment->id_session)
                ->with('error', 'Saldo Anda tidak mencukupi untuk pembayaran ini.');
        }

        // =====================================================
        // NOTIFIKASI BERHASIL
        // =====================================================

        $this->createNotification(
            $payment,
            'Pembayaran Berhasil',
            'Pembayaran untuk sesi charging #' .
            $payment->id_session .
            ' telah berhasil diproses.',
            'payment'
        );

        // =====================================================
        // KE INVOICE
        // =====================================================

        return redirect()
            ->route(
                'payment.invoice',
                $payment->id_payment
            )
            ->with(
                'success',
                'Pembayaran berhasil. Invoice telah dibuat.'
            );
    }


    // =========================================================
    // SIMULASI PEMBAYARAN GAGAL
    // =========================================================

    public function fail(Payment $payment)
    {
        // Cek pemilik
        $this->checkPaymentOwner($payment);

        // Pembayaran harus pending
        if ($payment->status !== 'pending') {

            return back()->with(
                'error',
                'Pembayaran ini sudah tidak dapat diproses.'
            );
        }

        // Ubah status menjadi gagal
        $payment->update([
            'status' => 'gagal',
        ]);

        // Buat notifikasi
        $this->createNotification(
            $payment,
            'Pembayaran Gagal',
            'Pembayaran untuk sesi charging #' .
            $payment->id_session .
            ' gagal diproses. Silakan coba metode pembayaran kembali.',
            'payment'
        );

        // Kembali ke halaman pembayaran
        return redirect()
            ->route(
                'payment.create',
                $payment->id_session
            )
            ->with(
                'error',
                'Pembayaran gagal. Silakan pilih metode pembayaran kembali.'
            );
    }


    // =========================================================
    // 23. CEK STATUS PEMBAYARAN
    // =========================================================

    public function status(Payment $payment)
    {
        // Cek pemilik
        $this->checkPaymentOwner($payment);

        if ($payment->status === 'refund') {
            return view('user.payment.status', compact('payment'));
        }

        // Jika berhasil
        if ($payment->status === 'berhasil') {

            return redirect()->route(
                'payment.invoice',
                $payment->id_payment
            );
        }

        // Jika pending, periksa batas waktu
        if ($payment->status === 'pending') {

            $batasWaktu = $payment->created_at
                ->copy()
                ->addMinutes(15);

            if (now()->greaterThanOrEqualTo($batasWaktu)) {

                $payment->update([
                    'status' => 'gagal',
                ]);

                $this->createNotification(
                    $payment,
                    'Pembayaran Kadaluarsa',
                    'Pembayaran untuk sesi charging #' .
                    $payment->id_session .
                    ' telah melewati batas waktu 15 menit.',
                    'payment'
                );

                return redirect()
                    ->route(
                        'payment.create',
                        $payment->id_session
                    )
                    ->with(
                        'error',
                        'Pembayaran sudah kadaluarsa. Silakan pilih metode pembayaran kembali.'
                    );
            }

            return redirect()->route(
                'payment.waiting',
                $payment->id_payment
            );
        }

        // Jika gagal
        return redirect()
            ->route(
                'payment.create',
                $payment->id_session
            )
            ->with(
                'error',
                'Pembayaran gagal atau sudah kadaluarsa. Silakan pilih metode pembayaran kembali.'
            );
    }



    // =========================================================
    // 24. INVOICE / STRUK
    // =========================================================

    public function invoice(Payment $payment)
    {
        // Cek pemilik payment
        $this->checkPaymentOwner($payment);

        // Invoice hanya dapat dibuka jika pembayaran berhasil
        if ($payment->status !== 'berhasil') {
            return redirect()
                ->route('payment.status', $payment->id_payment)
                ->with(
                    'error',
                    'Invoice hanya tersedia setelah pembayaran berhasil.'
                );
        }

        // Load data yang dibutuhkan invoice
        $payment->load([
            'session.charger',
            'session.vehicle',
            'session.user',
            'session.tariff',
        ]);

        $session = $payment->session;

        // Cek apakah pengguna sudah memberikan rating
        // untuk station tempat charging berlangsung
        $alreadyReviewed = false;

        if ($session && $session->charger) {

            $alreadyReviewed = StationReview::where(
                'id_location',
                $session->charger->id_location
            )
            ->where(
                'id_user',
                Auth::user()->id_user
            )
            ->exists();

        }

        // Tampilkan halaman invoice beserta status rating
        return view(
            'user.payment.invoice',
            compact(
                'payment',
                'session',
                'alreadyReviewed'
            )
        );
    }



    public function adminRefunds()
    {
        $payments = Payment::with(['session.user'])
            ->whereIn('status', ['berhasil', 'refund'])
            ->latest('created_at')->paginate(20);

        return view('admin.payments.refunds', compact('payments'));
    }

    public function wallet()
    {
        $user = Auth::user();
        $transactions = WalletTransaction::where('id_user', $user->id_user)
            ->latest()->paginate(15);

        return view('user.wallet.index', compact('user', 'transactions'));
    }

    /**
     * Top up dompet untuk mode demonstrasi/proyek.
     * Integrasi payment gateway produksi belum tersedia; submit dianggap sukses simulasi.
     */
    public function topUp(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:10000', 'max:5000000'],
        ], [
            'amount.min' => 'Minimal top up adalah Rp10.000.',
            'amount.max' => 'Maksimal top up adalah Rp5.000.000.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = \App\Models\User::where('id_user', Auth::user()->id_user)
                ->lockForUpdate()->firstOrFail();
            $amount = (int) $validated['amount'];
            $reference = 'TOPUP-' . Str::uuid();

            $user->saldo = (float) $user->saldo + $amount;
            $user->save();

            WalletTransaction::create([
                'id_user' => $user->id_user,
                'type' => 'credit',
                'amount' => $amount,
                'reference' => $reference,
                'description' => 'Top up saldo (simulasi pembayaran)',
            ]);
        });

        return redirect()->route('user.wallet')
            ->with('success', 'Top up berhasil (mode simulasi). Saldo Anda telah ditambahkan.');
    }

    // Refund admin dikreditkan ke dompet pengguna tepat satu kali.
    public function refundByAdmin(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $payment = Payment::whereKey($payment->getKey())->lockForUpdate()->firstOrFail();
            $payment->loadMissing('session');
            abort_unless($payment->session, 404);

            if ($payment->status === 'refund') {
                return;
            }
            if ($payment->status !== 'berhasil') {
                abort(422, 'Hanya pembayaran berhasil yang dapat direfund.');
            }

            $user = \App\Models\User::where('id_user', $payment->session->id_user)
                ->lockForUpdate()->firstOrFail();

            $transaction = WalletTransaction::firstOrCreate(
                ['reference' => 'REFUND-' . $payment->id_payment],
                [
                    'id_user' => $user->id_user,
                    'type' => 'refund',
                    'amount' => $payment->jumlah,
                    'description' => 'Refund pembayaran charging #' . $payment->id_session,
                ]
            );

            if ($transaction->wasRecentlyCreated) {
                $user->saldo = (float) $user->saldo + (float) $payment->jumlah;
                $user->save();
            }

            $payment->update(['status' => 'refund']);
            $this->createNotification(
                $payment,
                'Refund Berhasil',
                'Refund sebesar Rp ' . number_format((float) $payment->jumlah, 0, ',', '.') .
                ' telah masuk ke saldo EVChargeHub Anda.',
                'payment'
            );
        });

        return back()->with('success', 'Refund berhasil dikirim ke saldo pengguna.');
    }

    // =========================================================
    // MEMBUAT NOTIFIKASI
    // =========================================================

    private function createNotification(
        Payment $payment,
        string $title,
        string $message,
        string $type = 'payment'
    ) {
        $payment->loadMissing('session');

        if (!$payment->session) {
            return;
        }

        Notification::create([
            'user_id' => $payment->session->id_user,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => false,
        ]);
    }


    // =========================================================
    // CEK PEMILIK SESSION
    // =========================================================

    private function checkSessionOwner(
        ChargingSession $session
    ) {
        if (
            $session->id_user !==
            Auth::user()->id_user
        ) {
            abort(
                403,
                'Anda tidak memiliki akses ke sesi ini.'
            );
        }
    }


    // =========================================================
    // CEK PEMILIK PAYMENT
    // =========================================================

    private function checkPaymentOwner(
        Payment $payment
    ) {
        $payment->loadMissing('session');

        if (
            !$payment->session ||
            $payment->session->id_user !==
            Auth::user()->id_user
        ) {
            abort(
                403,
                'Anda tidak memiliki akses ke pembayaran ini.'
            );
        }
    }
}


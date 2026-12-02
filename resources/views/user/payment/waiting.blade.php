<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menunggu Pembayaran - EVChargeHub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #212529;
        }

        .container {
            max-width: 650px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
            text-align: center;
        }

        .icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #fff3cd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
        }

        h1 {
            margin: 0;
            color: #0f5132;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            margin-top: 10px;
            line-height: 1.5;
        }

        /* TIMER */

        .timer-box {
            margin: 30px 0;
            padding: 25px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 12px;
        }

        .timer-title {
            color: #555;
            font-size: 15px;
            margin-bottom: 10px;
        }

        #timer {
            font-size: 42px;
            font-weight: bold;
            color: #dc3545;
            letter-spacing: 2px;
        }

        #timer.expired {
            font-size: 25px;
            color: #842029;
            letter-spacing: 0;
        }

        /* INFORMASI PEMBAYARAN */

        .payment-info {
            text-align: left;
            margin-top: 25px;
            border-top: 1px solid #eee;
        }

        .info {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            color: #666;
        }

        .value {
            font-weight: bold;
            text-align: right;
            overflow-wrap: anywhere;
        }

        /* VIRTUAL ACCOUNT */

        .va-box {
            margin-top: 25px;
            padding: 25px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 12px;
            text-align: left;
        }

        .va-title {
            font-size: 20px;
            font-weight: bold;
            color: #0f5132;
            margin-bottom: 15px;
            text-align: center;
        }

        .va-bank {
            text-align: center;
            color: #555;
            margin-bottom: 20px;
        }

        .va-label {
            font-size: 13px;
            color: #777;
            margin-bottom: 7px;
        }

        .va-number {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            overflow-wrap: anywhere;
        }

        .copy-va {
            margin-left: auto;
            border: none;
            background: #0d6efd;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            white-space: nowrap;
        }

        .copy-va:hover {
            background: #0b5ed7;
        }

        .va-amount {
            margin-top: 15px;
            font-size: 15px;
        }

        .va-amount strong {
            color: #0f5132;
            font-size: 18px;
        }

        .va-warning {
            margin-top: 15px;
            padding: 10px;
            background: #fff3cd;
            color: #664d03;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
        }

        /* QRIS */

        .qris {
            margin-top: 25px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            border: 1px solid #ddd;
        }

        .qris-title {
            font-weight: bold;
            color: #0f5132;
            margin-bottom: 15px;
        }

        .qris img {
            width: 220px;
            height: 220px;
            max-width: 100%;
            background: white;
            padding: 10px;
            border-radius: 8px;
        }

        .qris-text {
            margin-top: 12px;
            color: #666;
            font-size: 13px;
            line-height: 1.5;
        }

        /* TOTAL PEMBAYARAN */

        .total {
            margin-top: 20px;
            padding: 18px;
            background: #e8f8ef;
            border-radius: 10px;
            text-align: center;
        }

        .total-label {
            color: #0f5132;
            font-weight: bold;
        }

        .total-price {
            margin-top: 8px;
            font-size: 27px;
            font-weight: bold;
            color: #0f5132;
        }

        /* STATUS */

        .status {
            margin-top: 20px;
            padding: 12px;
            background: #fff3cd;
            color: #664d03;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        .status.expired {
            background: #f8d7da;
            color: #842029;
        }

        /* BUTTON */

        .buttons {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 13px 20px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            font-family: Arial, sans-serif;
            display: inline-block;
            text-align: center;
        }

        .btn-pay {
            background: #0d6efd;
            color: white;
        }

        .btn-pay:hover {
            background: #0b5ed7;
        }

        .btn-fail {
            background: #dc3545;
            color: white;
        }

        .btn-fail:hover {
            background: #bb2d3b;
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        .btn-back:hover {
            background: #5c636a;
        }

        .btn:disabled {
            background: #adb5bd;
            cursor: not-allowed;
        }

        /* SIMULASI */

        .simulation {
            margin-top: 20px;
            padding: 15px;
            background: #fff5f5;
            border: 1px dashed #dc3545;
            border-radius: 10px;
        }

        .simulation-title {
            color: #842029;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .simulation-text {
            color: #666;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .warning {
            margin-top: 20px;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px auto;
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .info {
                flex-direction: column;
                gap: 5px;
            }

            .value {
                text-align: left;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons form,
            .buttons .btn {
                width: 100%;
            }

            .va-number {
                flex-direction: column;
                text-align: center;
            }

            .copy-va {
                margin-left: 0;
                width: 100%;
            }

            #timer {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | Menghitung Sisa Waktu Pembayaran
    |--------------------------------------------------------------------------
    | Batas waktu pembayaran adalah 15 menit sejak pembayaran dibuat.
    */

    $remainingSeconds = $payment->created_at
        ? max(
            0,
            (int) now()->diffInSeconds(
                $payment->created_at->copy()->addMinutes(15),
                false
            )
        )
        : 0;

    $bankName = $vaBankName ?? '-';
    $virtualAccount = $vaNumber ?? '-';
@endphp

<div class="container">

    <div class="card">

        {{-- ICON --}}

        <div class="icon">⏳</div>

        <h1>Menunggu Pembayaran</h1>

        <div class="subtitle">
            Silakan selesaikan pembayaran Anda.
            Waktu pembayaran tersedia selama 15 menit.
        </div>

        {{-- TIMER --}}

        <div class="timer-box">

            <div class="timer-title">
                Waktu Pembayaran Tersisa
            </div>

            <div id="timer">15:00</div>

        </div>

        {{-- INFORMASI PEMBAYARAN --}}

        <div class="payment-info">

            <div class="info">
                <span class="label">ID Pembayaran</span>

                <span class="value">
                    #{{ $payment->id_payment }}
                </span>
            </div>

            <div class="info">
                <span class="label">ID Sesi</span>

                <span class="value">
                    #{{ $payment->id_session }}
                </span>
            </div>

            <div class="info">
                <span class="label">Metode Pembayaran</span>

                <span class="value">
                    @if($payment->metode === 'virtual_account')
                        Virtual Account
                    @elseif($payment->metode === 'card')
                        Kartu Debit / Kredit
                    @elseif($payment->metode === 'qr')
                        QRIS
                    @elseif($payment->metode === 'saldo')
                        Saldo
                    @else
                        {{ strtoupper($payment->metode) }}
                    @endif
                </span>
            </div>

        </div>

        {{-- VIRTUAL ACCOUNT --}}

        @if($payment->metode === 'virtual_account')

            <div class="va-box">

                <div class="va-title">
                    Transfer Virtual Account
                </div>

                <div class="va-bank">
                    Bank:
                    <strong>{{ $bankName }}</strong>
                </div>

                <div class="va-label">
                    Nomor Virtual Account
                </div>

                <div class="va-number">

                    <span id="va-number">{{ $virtualAccount }}</span>

                    <button
                        type="button"
                        onclick="copyVA()"
                        class="copy-va"
                        id="copy-button"
                    >
                        📋 Salin
                    </button>

                </div>

                <div class="va-amount">

                    Total Pembayaran:

                    <br>

                    <strong>
                        Rp {{ number_format((float) $payment->jumlah, 0, ',', '.') }}
                    </strong>

                </div>

                <div class="va-warning">
                    ⚠️ Nomor Virtual Account ini merupakan nomor
                    simulasi untuk kebutuhan pengujian sistem EVChargeHub.

                    <br><br>

                    Nomor ini belum terhubung dengan bank sungguhan.
                </div>

            </div>

        @endif

        {{-- QRIS --}}

        @if($payment->metode === 'qr')

            <div class="qris">

                <div class="qris-title">
                    Scan QRIS untuk Membayar
                </div>

                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode('EVChargeHub-Payment-' . $payment->id_payment . '-Rp' . $payment->jumlah) }}"
                    alt="QRIS Simulasi EVChargeHub"
                >

                <div class="qris-text">
                    QR Code ini merupakan simulasi untuk pengujian
                    sistem EVChargeHub.

                    <br><br>

                    QR Code belum terhubung dengan penyedia
                    pembayaran QRIS sungguhan.
                </div>

            </div>

        @endif

        {{-- TOTAL PEMBAYARAN --}}

        <div class="total">

            <div class="total-label">
                Total Pembayaran
            </div>

            <div class="total-price">
                Rp {{ number_format((float) $payment->jumlah, 0, ',', '.') }}
            </div>

        </div>

        {{-- STATUS --}}

        <div id="status-message" class="status">
            Menunggu pembayaran...
        </div>

        {{-- BUTTON --}}

        <div class="buttons">

            {{-- SIMULASI BERHASIL --}}

            <form
                action="{{ route('payment.complete', $payment->id_payment) }}"
                method="POST"
                id="complete-payment-form"
            >

                @csrf

                <button
                    type="submit"
                    class="btn btn-pay"
                    id="pay-button"
                    {{ $remainingSeconds <= 0 ? 'disabled' : '' }}
                >
                    ✓ Saya Sudah Membayar
                </button>

            </form>

            {{-- KEMBALI --}}

            <a
                href="{{ route('charging.monitor', $payment->id_session) }}"
                class="btn btn-back"
            >
                ← Kembali
            </a>

        </div>

        {{-- SIMULASI GAGAL --}}

        <div class="simulation">

            <div class="simulation-title">
                Simulasi Pembayaran Gagal
            </div>

            <div class="simulation-text">
                Gunakan tombol di bawah untuk menguji kondisi
                pembayaran gagal dan notifikasi pembayaran gagal.
            </div>

            <form
                action="{{ route('payment.fail', $payment->id_payment) }}"
                method="POST"
                id="fail-payment-form"
            >

                @csrf

                <button
                    type="submit"
                    class="btn btn-fail"
                    id="fail-button"
                    {{ $remainingSeconds <= 0 ? 'disabled' : '' }}
                >
                    ✕ Simulasikan Pembayaran Gagal
                </button>

            </form>

        </div>

        <div class="warning">
            Jangan menutup halaman sebelum pembayaran selesai diproses.
            Pastikan status pembayaran sudah diperbarui oleh sistem.
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ELEMEN HALAMAN
    |--------------------------------------------------------------------------
    */

    let remainingSeconds = Math.max(
        0,
        Number(@json($remainingSeconds))
    );

    const timerElement = document.getElementById('timer');
    const statusMessage = document.getElementById('status-message');

    const payButton = document.getElementById('pay-button');
    const failButton = document.getElementById('fail-button');

    const completeForm = document.getElementById('complete-payment-form');
    const failForm = document.getElementById('fail-payment-form');

    let timerInterval = null;


    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN TOMBOL PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    function disablePaymentButtons() {

        if (payButton) {
            payButton.disabled = true;
        }

        if (failButton) {
            failButton.disabled = true;
        }

    }


    /*
    |--------------------------------------------------------------------------
    | TIMER PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    function expirePayment() {

        timerElement.textContent = 'Waktu Habis';

        timerElement.classList.add('expired');

        statusMessage.textContent =
            'Waktu pembayaran telah habis. Pembayaran tidak dapat diproses lagi. Silakan periksa status transaksi Anda.';

        statusMessage.classList.add('expired');

        disablePaymentButtons();

        if (timerInterval) {
            clearInterval(timerInterval);
        }

    }


    function updateTimer() {

        if (remainingSeconds <= 0) {
            expirePayment();
            return;
        }

        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;

        timerElement.textContent =
            String(minutes).padStart(2, '0') +
            ':' +
            String(seconds).padStart(2, '0');

        remainingSeconds--;

    }


    // Jalankan timer saat halaman dibuka.

    if (remainingSeconds <= 0) {

        expirePayment();

    } else {

        updateTimer();

        timerInterval = setInterval(updateTimer, 1000);

    }


    /*
    |--------------------------------------------------------------------------
    | SALIN NOMOR VIRTUAL ACCOUNT
    |--------------------------------------------------------------------------
    */

    window.copyVA = function () {

        const numberElement = document.getElementById('va-number');

        if (!numberElement) {
            return;
        }

        const number = numberElement.textContent.trim();

        if (!number || number === '-') {

            alert('Nomor Virtual Account belum tersedia.');

            return;

        }

        function showCopySuccess() {

            const copyButton = document.getElementById('copy-button');

            if (copyButton) {

                copyButton.textContent = '✓ Tersalin';

                setTimeout(function () {
                    copyButton.textContent = '📋 Salin';
                }, 2000);

            }

        }


        if (navigator.clipboard && window.isSecureContext) {

            navigator.clipboard.writeText(number)
                .then(function () {

                    showCopySuccess();

                })
                .catch(function () {

                    alert('Nomor Virtual Account: ' + number);

                });

        } else {

            const temp = document.createElement('textarea');

            temp.value = number;

            temp.style.position = 'fixed';
            temp.style.opacity = '0';

            document.body.appendChild(temp);

            temp.select();

            try {

                const copied = document.execCommand('copy');

                if (copied) {
                    showCopySuccess();
                } else {
                    alert('Nomor Virtual Account: ' + number);
                }

            } catch (error) {

                alert('Nomor Virtual Account: ' + number);

            }

            document.body.removeChild(temp);

        }

    };


    /*
    |--------------------------------------------------------------------------
    | FORM PEMBAYARAN BERHASIL
    |--------------------------------------------------------------------------
    */

    if (completeForm) {

        completeForm.addEventListener('submit', function (event) {

            if (remainingSeconds <= 0) {

                event.preventDefault();

                expirePayment();

                alert('Waktu pembayaran telah habis.');

                return;

            }

            if (payButton) {

                payButton.disabled = true;

                payButton.textContent = '⏳ Memproses Pembayaran...';

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | FORM SIMULASI PEMBAYARAN GAGAL
    |--------------------------------------------------------------------------
    */

    if (failForm) {

        failForm.addEventListener('submit', function (event) {

            if (remainingSeconds <= 0) {

                event.preventDefault();

                expirePayment();

                alert('Waktu pembayaran telah habis.');

                return;

            }

            if (failButton) {

                failButton.disabled = true;

                failButton.textContent = '⏳ Memproses...';

            }

        });

    }

});
</script>

</body>
</html>

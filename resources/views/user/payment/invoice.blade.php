<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Invoice Pembayaran - EVChargeHub</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
        }

        .invoice {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #0d6efd;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            margin-top: 10px;
        }

        .subtitle {
            color: #666;
            margin-top: 5px;
        }

        .success {
            text-align: center;
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 10px;
            color: #333;
        }

        .info {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            color: #666;
        }

        .value {
            font-weight: bold;
            text-align: right;
        }

        .total {
            margin-top: 25px;
            padding: 20px;
            background: #e8f8ef;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 18px;
            font-weight: bold;
            color: #0f5132;
        }

        .total-price {
            font-size: 25px;
            font-weight: bold;
            color: #0f5132;
        }

        .reference {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .reference-code {
            margin-top: 7px;
            font-family: monospace;
            word-break: break-all;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            border: none;
            font-size: 15px;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        .btn-print {
            background: #0d6efd;
        }

        .btn-print:hover {
            background: #0b5ed7;
        }

        .btn-status {
            background: #198754;
        }

        .btn-status:hover {
            background: #157347;
        }

        .btn-back {
            background: #6c757d;
        }

        .btn-back:hover {
            background: #5c636a;
        }


        /* =========================
           RATING & ULASAN
        ========================= */

        .review-section {
            margin-top: 30px;
            background: white;
            border-radius: 18px;
            padding: 25px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .review-section h2 {
            margin: 0 0 20px;
            color: #064e3b;
        }

        .rating-summary {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px;
            background: #f0fdf4;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .rating-number {
            font-size: 42px;
            font-weight: bold;
            color: #087f5b;
        }

        .stars {
            font-size: 22px;
            letter-spacing: 2px;
        }

        .rating-total {
            margin-top: 5px;
            color: #64748b;
            font-size: 13px;
        }

        .review-form {
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .review-form h3,
        .review-list h3 {
            color: #064e3b;
            margin-top: 0;
        }

        .review-form label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
            font-size: 13px;
            color: #374151;
        }

        .rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 3px;
        }

        .rating-input input {
            display: none;
        }

        .rating-input label {
            font-size: 28px;
            cursor: pointer;
            margin: 0;
            filter: grayscale(1);
            transition: 0.2s;
        }

        .rating-input label:hover,
        .rating-input label:hover ~ label,
        .rating-input input:checked ~ label {
            filter: grayscale(0);
        }

        .review-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            resize: vertical;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            box-sizing: border-box;
        }

        .review-form textarea:focus {
            outline: none;
            border-color: #07895f;
        }

        .review-button {
            margin-top: 15px;
            padding: 11px 18px;
            background: #07895f;
            color: white;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
        }

        .review-button:hover {
            background: #056c4c;
        }

        .review-card {
            padding: 18px;
            border-bottom: 1px solid #e5e7eb;
        }

        .review-card:last-child {
            border-bottom: none;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .review-header strong {
            color: #064e3b;
            font-size: 14px;
        }

        .review-header span {
            font-size: 16px;
        }

        .review-card p {
            margin: 10px 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .review-card small {
            color: #94a3b8;
            font-size: 11px;
        }

        .empty-review {
            padding: 25px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        .success-message {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .error-message {
            padding: 12px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .review-info {
            padding: 15px;
            background: #f8fafc;
            border-radius: 10px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }


        @media (max-width: 700px) {

            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .invoice {
                padding: 20px;
            }

            .review-section {
                padding: 18px;
            }

            .review-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .total {
                gap: 10px;
                flex-wrap: wrap;
            }

        }


        /* =========================
           PRINT
        ========================= */

        @media print {

            body {
                background: white;
            }

            .container {
                margin: 0;
                max-width: none;
            }

            .invoice {
                box-shadow: none;
                border-radius: 0;
            }

            .buttons,
            .review-section {
                display: none;
            }

        }

    </style>

</head>

<body>

    @php
        $session = $payment->session;
    @endphp

    <div class="container">

        <div class="invoice">

            {{-- HEADER --}}

            <div class="header">

                <div class="logo">
                    EVChargeHub
                </div>

                <div class="title">
                    INVOICE / STRUK PEMBAYARAN
                </div>

                <div class="subtitle">
                    Bukti pembayaran charging kendaraan listrik
                </div>

            </div>


            {{-- STATUS --}}

            @if($payment->status === 'berhasil')

                <div class="success">
                    ✓ PEMBAYARAN BERHASIL
                </div>

            @endif


            {{-- INFORMASI PEMBAYARAN --}}

            <div class="section-title">
                Informasi Pembayaran
            </div>

            <div class="info">

                <span class="label">
                    ID Pembayaran
                </span>

                <span class="value">
                    #{{ $payment->id_payment }}
                </span>

            </div>

            <div class="info">

                <span class="label">
                    ID Sesi Charging
                </span>

                <span class="value">
                    #{{ $payment->id_session }}
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Metode Pembayaran
                </span>

                <span class="value">
                    {{ strtoupper($payment->metode) }}
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Waktu Pembayaran
                </span>

                <span class="value">

                    @if($payment->waktu_pembayaran)

                        {{ \Carbon\Carbon::parse(
                            $payment->waktu_pembayaran
                        )->format('d-m-Y H:i:s') }}

                    @else

                        -

                    @endif

                </span>

            </div>


            {{-- INFORMASI CHARGING --}}

            <div class="section-title">
                Informasi Charging
            </div>

            <div class="info">

                <span class="label">
                    Charger
                </span>

                <span class="value">
                    {{ $session->charger->kode_perangkat ?? '-' }}
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Tipe Konektor
                </span>

                <span class="value">
                    {{ $session->charger->tipe_konektor ?? '-' }}
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Daya Charger
                </span>

                <span class="value">
                    {{ $session->charger->daya_kw ?? '-' }} kW
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Kendaraan
                </span>

                <span class="value">
                    {{ $session->vehicle->merek ?? '-' }}
                    {{ $session->vehicle->model ?? '' }}
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Nomor Polisi
                </span>

                <span class="value">
                    {{ $session->vehicle->nomor_polisi ?? '-' }}
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Waktu Mulai
                </span>

                <span class="value">

                    {{ $session->waktu_mulai
                        ? $session->waktu_mulai->format('d-m-Y H:i:s')
                        : '-' }}

                </span>

            </div>

            <div class="info">

                <span class="label">
                    Waktu Selesai
                </span>

                <span class="value">

                    {{ $session->waktu_selesai
                        ? $session->waktu_selesai->format('d-m-Y H:i:s')
                        : '-' }}

                </span>

            </div>

            <div class="info">

                <span class="label">
                    Energi Digunakan
                </span>

                <span class="value">
                    {{ $session->energi_kwh ?? 0 }} kWh
                </span>

            </div>

            <div class="info">

                <span class="label">
                    Durasi Charging
                </span>

                <span class="value">
                    {{ $session->durasi_menit ?? 0 }} menit
                </span>

            </div>


            {{-- TOTAL --}}

            <div class="total">

                <div class="total-label">
                    Total Pembayaran
                </div>

                <div class="total-price">

                    Rp {{ number_format(
                        $payment->jumlah,
                        0,
                        ',',
                        '.'
                    ) }}

                </div>

            </div>


            {{-- REFERENSI --}}

            <div class="reference">

                <strong>
                    Nomor Referensi
                </strong>

                <div class="reference-code">
                    {{ $payment->referensi_gateway ?? '-' }}
                </div>

            </div>


            {{-- BUTTON --}}

            <div class="buttons">

                <button
                    type="button"
                    onclick="window.print()"
                    class="btn btn-print"
                >
                    🖨 Cetak Invoice
                </button>

                <a
                    href="{{ route('stations.index') }}"
                    class="btn btn-back"
                >
                    Kembali ke Station
                </a>

            </div>

        </div>


        {{-- =========================================
             RATING DAN ULASAN SETELAH PEMBAYARAN
        ========================================= --}}

        @if(
            $payment->status === 'berhasil' &&
            $session &&
            $session->status === 'selesai' &&
            $session->charger
        )

            @php

                $location = $session->charger->location;

                $averageRating = $location
                    ? ($location->reviews->avg('rating') ?? 0)
                    : 0;

                $totalReviews = $location
                    ? $location->reviews->count()
                    : 0;

            @endphp

            <div class="review-section">

                <h2>
                    ⭐ Rating & Ulasan
                </h2>


                {{-- RATING RATA-RATA --}}

                <div class="rating-summary">

                    <div class="rating-number">
                        {{ number_format($averageRating, 1) }}
                    </div>

                    <div>

                        <div class="stars">

                            @for($i = 1; $i <= 5; $i++)

                                @if($i <= round($averageRating))
                                    ⭐
                                @else
                                    ☆
                                @endif

                            @endfor

                        </div>

                        <div class="rating-total">
                            {{ $totalReviews }} ulasan
                        </div>

                    </div>

                </div>


                {{-- FORM RATING --}}

                <div class="review-form">

                    <h3>
                        Berikan Rating dan Ulasan
                    </h3>


                    @if(session('success'))

                        <div class="success-message">
                            {{ session('success') }}
                        </div>

                    @endif


                    @if($errors->any())

                        <div class="error-message">

                            @foreach($errors->all() as $error)

                                <div>
                                    {{ $error }}
                                </div>

                            @endforeach

                        </div>

                    @endif


                    @if($alreadyReviewed)

                        <div class="success-message">

                            ✓ Anda sudah memberikan rating dan ulasan
                            untuk station ini. Terima kasih atas penilaian Anda!

                        </div>

                    @else

                        <form
                            action="{{ route(
                                'station.reviews.store',
                                $session->charger->id_location
                            ) }}"
                            method="POST"
                        >

                            @csrf

                            <label>
                                Rating Station
                            </label>

                            <div class="rating-input">

                                @for($i = 5; $i >= 1; $i--)

                                    <input
                                        type="radio"
                                        name="rating"
                                        value="{{ $i }}"
                                        id="star{{ $i }}"
                                        {{ old('rating') == $i ? 'checked' : '' }}
                                        required
                                    >

                                    <label for="star{{ $i }}">
                                        ⭐
                                    </label>

                                @endfor

                            </div>


                            <label for="ulasan">
                                Ulasan Pengalaman Anda
                            </label>

                            <textarea
                                name="ulasan"
                                id="ulasan"
                                rows="4"
                                maxlength="1000"
                                placeholder="Ceritakan pengalaman Anda menggunakan station ini..."
                            >{{ old('ulasan') }}</textarea>


                            <button
                                type="submit"
                                class="review-button"
                            >
                                ⭐ Kirim Rating dan Ulasan
                            </button>

                        </form>

                    @endif

                </div>


                {{-- DAFTAR ULASAN --}}

                <div class="review-list">

                    <h3>
                        Ulasan Pengguna
                    </h3>

                    @if($location)

                        @forelse(
                            $location->reviews->sortByDesc('created_at')
                            as $review
                        )

                            <div class="review-card">

                                <div class="review-header">

                                    <strong>
                                        {{ $review->user->nama ?? 'Pengguna' }}
                                    </strong>

                                    <span>
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                    </span>

                                </div>

                                @if($review->ulasan)

                                    <p>
                                        {{ $review->ulasan }}
                                    </p>

                                @endif

                                <small>
                                    {{ $review->created_at
                                        ? $review->created_at->format('d/m/Y H:i')
                                        : '-' }}
                                </small>

                            </div>

                        @empty

                            <div class="empty-review">
                                Belum ada ulasan untuk station ini.
                            </div>

                        @endforelse

                    @else

                        <div class="empty-review">
                            Informasi station tidak tersedia.
                        </div>

                    @endif

                </div>

            </div>

        @endif

    </div>

</body>

</html>

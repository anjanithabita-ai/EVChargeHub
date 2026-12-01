<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran - EVChargeHub</title>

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
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .08);
        }

        h1 {
            margin-top: 0;
            color: #0f5132;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .info {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            line-height: 1.5;
        }

        .label {
            font-weight: bold;
        }

        .total {
            margin-top: 20px;
            padding: 18px;
            background: #e8f8ef;
            border-radius: 10px;
        }

        .total-label {
            font-weight: bold;
            color: #0f5132;
        }

        .total-price {
            font-size: 28px;
            font-weight: bold;
            margin-top: 8px;
            color: #0f5132;
        }

        .payment-title {
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: bold;
        }

        .method {
            display: block;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: .2s;
        }

        .method:hover {
            background: #f8f9fa;
        }

        .method:has(input:checked) {
            border-color: #198754;
            background: #f0fff6;
        }

        .method input {
            margin-right: 10px;
            accent-color: #198754;
        }

        .method-name {
            font-weight: bold;
        }

        .method-description {
            display: block;
            margin-left: 25px;
            margin-top: 5px;
            color: #777;
            font-size: 14px;
            line-height: 1.5;
        }

        .sub-options {
            display: none;
            margin: 10px 0 18px;
            padding: 18px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .sub-options select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            margin-top: 10px;
            background: white;
            font-size: 14px;
            cursor: pointer;
        }

        .sub-options select:focus {
            outline: none;
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, .12);
        }

        .bank-info {
            display: none;
            margin-top: 15px;
            padding: 13px;
            background: #e8f8ef;
            border-radius: 8px;
            color: #0f5132;
            font-size: 14px;
            line-height: 1.5;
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
            border: none;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 15px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .btn-payment {
            background: #0d6efd;
            flex: 1;
        }

        .btn-payment:hover:not(:disabled) {
            background: #0b5ed7;
        }

        .btn-payment:disabled {
            background: #9bbcf5;
            cursor: not-allowed;
        }

        .btn-back {
            background: #6c757d;
        }

        .btn-back:hover {
            background: #5c636a;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 8px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px auto;
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .total-price {
                font-size: 24px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Pembayaran</h1>

        <div class="subtitle">
            Pilih metode pembayaran untuk menyelesaikan transaksi charging EVChargeHub.
        </div>

        <div style="background:#e8f8ef;padding:14px 16px;border-radius:10px;margin-bottom:18px;color:#0f5132;">
            <strong>Saldo EVChargeHub:</strong>
            <span style="font-size:20px;font-weight:bold;">
                Rp {{ number_format((float) $saldo, 0, ',', '.') }}
            </span>
            <a href="{{ route('user.wallet') }}" style="float:right;color:#0f5132;font-weight:bold;">Lihat dompet</a>
        </div>

        {{-- ALERT ERROR --}}
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR VALIDASI --}}
        @if($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-bottom: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMASI CHARGER --}}
        <div class="info">
            <span class="label">Kode Charger:</span>
            {{ optional($session->charger)->kode_perangkat ?? '-' }}
        </div>

        {{-- INFORMASI KENDARAAN --}}
        <div class="info">
            <span class="label">Kendaraan:</span>
            {{ optional($session->vehicle)->merek ?? '-' }}
            {{ optional($session->vehicle)->model ?? '' }}
        </div>

        {{-- NOMOR POLISI --}}
        <div class="info">
            <span class="label">Nomor Polisi:</span>
            {{ optional($session->vehicle)->nomor_polisi ?? '-' }}
        </div>

        {{-- ENERGI --}}
        <div class="info">
            <span class="label">Energi:</span>
            {{ number_format((float) $session->energi_kwh, 2, ',', '.') }}
            kWh
        </div>

        {{-- DURASI --}}
        <div class="info">
            <span class="label">Durasi Charging:</span>
            {{ $session->durasi_menit ?? 0 }} menit
        </div>

        {{-- TARIF --}}
        <div class="info">
            <span class="label">Tarif:</span>
            Rp {{ number_format((float) optional($session->tariff)->harga_per_kwh, 0, ',', '.') }}/kWh
        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="total">
            <div class="total-label">
                Total Pembayaran
            </div>

            <div class="total-price">
                Rp {{ number_format((float) $session->total_biaya, 0, ',', '.') }}
            </div>
        </div>

        <div class="payment-title">
            Pilih Metode Pembayaran
        </div>

        <form
            id="payment-form"
            action="{{ route('payment.process', $session->id_session) }}"
            method="POST"
        >

            @csrf

            {{-- VIRTUAL ACCOUNT --}}
            <label class="method">

                <input
                    type="radio"
                    name="metode"
                    value="virtual_account"
                    required
                    {{ old('metode') === 'virtual_account' ? 'checked' : '' }}
                >

                <span class="method-name">
                    🏦 Transfer Virtual Account
                </span>

                <span class="method-description">
                    Transfer melalui Virtual Account bank.
                </span>

            </label>

            {{-- PILIH BANK --}}
            <div class="sub-options" id="va-options">

                <strong>Pilih Bank</strong>

                <select
                    name="bank_va"
                    id="bank_va"
                    disabled
                >

                    <option value="">-- Pilih Bank --</option>

                    <option value="bca" {{ old('bank_va') === 'bca' ? 'selected' : '' }}>
                        BCA
                    </option>

                    <option value="bni" {{ old('bank_va') === 'bni' ? 'selected' : '' }}>
                        BNI
                    </option>

                    <option value="bri" {{ old('bank_va') === 'bri' ? 'selected' : '' }}>
                        BRI
                    </option>

                    <option value="mandiri" {{ old('bank_va') === 'mandiri' ? 'selected' : '' }}>
                        Bank Mandiri
                    </option>

                    <option value="cimb" {{ old('bank_va') === 'cimb' ? 'selected' : '' }}>
                        CIMB Niaga
                    </option>

                    <option value="permata" {{ old('bank_va') === 'permata' ? 'selected' : '' }}>
                        PermataBank
                    </option>

                    <option value="bsi" {{ old('bank_va') === 'bsi' ? 'selected' : '' }}>
                        Bank Syariah Indonesia
                    </option>

                    <option value="danamon" {{ old('bank_va') === 'danamon' ? 'selected' : '' }}>
                        Bank Danamon
                    </option>

                </select>

                <div class="bank-info" id="bank-info">

                    <strong>Bank dipilih:</strong>
                    <span id="selected-bank"></span>

                    <br><br>

                    Nomor Virtual Account akan ditampilkan setelah Anda menekan tombol Proses Pembayaran.

                </div>

                <p style="font-size:13px;color:#777;margin-bottom:0;margin-top:12px;line-height:1.5;">
                    Silakan pilih bank yang akan digunakan untuk melakukan transfer Virtual Account.
                </p>

            </div>

            {{-- SALDO EVCHARGEHUB --}}
            <label class="method">
                <input
                    type="radio"
                    name="metode"
                    value="saldo"
                    {{ old('metode') === 'saldo' ? 'checked' : '' }}
                >
                <span class="method-name">👛 Saldo EVChargeHub</span>
                <span class="method-description">
                    Bayar langsung menggunakan saldo dompet Anda. Saldo akan dipotong setelah pembayaran dikonfirmasi.
                    Saldo tersedia: <strong>Rp {{ number_format((float) $saldo, 0, ',', '.') }}</strong>.
                </span>
            </label>

            {{-- QRIS --}}
            <label class="method">

                <input
                    type="radio"
                    name="metode"
                    value="qr"
                    {{ old('metode') === 'qr' ? 'checked' : '' }}
                >

                <span class="method-name">
                    ▦ QRIS
                </span>

                <span class="method-description">
                    Pembayaran menggunakan QRIS. Barcode akan ditampilkan setelah Anda menekan tombol Proses Pembayaran.
                </span>

            </label>

            {{-- ERROR BANK --}}
            @error('bank_va')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

            {{-- ERROR METODE --}}
            @error('metode')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

            {{-- TOMBOL --}}
            <div class="buttons">

                <a
                    href="{{ route('charging.monitor', $session->id_session) }}"
                    class="btn btn-back"
                >
                    ← Kembali
                </a>

                <button
                    type="submit"
                    id="payment-button"
                    class="btn btn-payment"
                >
                    💳 Proses Pembayaran
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const radios = document.querySelectorAll('input[name="metode"]');
    const vaBox = document.getElementById('va-options');
    const vaSelect = document.getElementById('bank_va');
    const bankInfo = document.getElementById('bank-info');
    const selectedBank = document.getElementById('selected-bank');
    const paymentButton = document.getElementById('payment-button');
    const paymentForm = document.getElementById('payment-form');

    const bankNames = {
        bca: 'BCA',
        bni: 'BNI',
        bri: 'BRI',
        mandiri: 'Bank Mandiri',
        cimb: 'CIMB Niaga',
        permata: 'PermataBank',
        bsi: 'Bank Syariah Indonesia',
        danamon: 'Bank Danamon'
    };

    function togglePayment() {

        const selected = document.querySelector(
            'input[name="metode"]:checked'
        );

        const method = selected ? selected.value : '';

        // Atur pilihan Virtual Account
        if (method === 'virtual_account') {

            vaBox.style.display = 'block';
            vaSelect.disabled = false;
            vaSelect.required = true;

            if (vaSelect.value) {
                selectedBank.textContent = bankNames[vaSelect.value] || '';
                bankInfo.style.display = 'block';
            } else {
                bankInfo.style.display = 'none';
            }

            paymentButton.disabled = !vaSelect.value;

        }

        // Atur pilihan QRIS
        else if (method === 'qr') {

            vaBox.style.display = 'none';
            vaSelect.disabled = true;
            vaSelect.required = false;

            bankInfo.style.display = 'none';

            paymentButton.disabled = false;

        }

        // Atur pilihan Saldo EVChargeHub
        else if (method === 'saldo') {

            vaBox.style.display = 'none';
            vaSelect.disabled = true;
            vaSelect.required = false;

            bankInfo.style.display = 'none';

            // Aktifkan tombol pembayaran
            paymentButton.disabled = false;
        }

        // Belum memilih metode
        else {

            vaBox.style.display = 'none';
            vaSelect.disabled = true;
            vaSelect.required = false;

            bankInfo.style.display = 'none';

            paymentButton.disabled = true;

        }
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', togglePayment);
    });

    vaSelect.addEventListener('change', togglePayment);

    paymentForm.addEventListener('submit', function (event) {

        const selected = document.querySelector(
            'input[name="metode"]:checked'
        );

        if (!selected) {
            event.preventDefault();
            alert('Silakan pilih metode pembayaran.');
            return;
        }

        if (
            selected.value === 'virtual_account' &&
            !vaSelect.value
        ) {
            event.preventDefault();
            alert('Silakan pilih bank terlebih dahulu.');
            vaSelect.focus();
            return;
        }

        if (
            selected.value !== 'virtual_account' &&
            selected.value !== 'qr' &&
            selected.value !== 'saldo'
        ) {
            event.preventDefault();
            alert('Metode pembayaran tidak valid.');
            return;
        }

        paymentButton.disabled = true;
        paymentButton.textContent = '⏳ Memproses Pembayaran...';
    });

    togglePayment();

});
</script>

</body>
</html>

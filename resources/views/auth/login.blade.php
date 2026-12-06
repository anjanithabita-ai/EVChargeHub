<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - EVChargeHub</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            background: #f1f7f5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 55px rgba(0, 75, 60, 0.12);
        }

        /* BAGIAN KIRI */
        .login-banner {
            background: linear-gradient(145deg, #006b59, #008b70);
            padding: 50px 42px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-banner::before,
        .login-banner::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
        }

        .login-banner::before {
            width: 300px;
            height: 300px;
            right: -120px;
            top: -100px;
        }

        .login-banner::after {
            width: 230px;
            height: 230px;
            left: -100px;
            bottom: -100px;
        }

        .brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: white;
            color: #006b59;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
        }

        .brand h2 {
            font-size: 21px;
            margin-bottom: 4px;
        }

        .brand p {
            font-size: 11px;
            opacity: 0.8;
        }

        .banner-content {
            position: relative;
            z-index: 1;
            margin: 50px 0;
        }

        .banner-content h1 {
            font-size: 35px;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .banner-content p {
            font-size: 14px;
            line-height: 1.8;
            color: rgba(255,255,255,0.85);
            max-width: 360px;
        }

        .banner-features {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: rgba(255,255,255,0.95);
        }

        .feature-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* BAGIAN KANAN */
        .login-panel {
            padding: 55px 55px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 30px;
        }

        .login-heading .welcome-text {
            color: #00856f;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .login-heading h2 {
            font-size: 29px;
            color: #203b34;
            margin-bottom: 10px;
        }

        .login-heading p {
            font-size: 13px;
            color: #84918d;
            line-height: 1.6;
        }

        /* ERROR */
        .error-message {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #f5c2c2;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .error-message ul {
            padding-left: 18px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #344b44;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid #dce5e1;
            border-radius: 9px;
            background: #fbfdfc;
            font-size: 14px;
            color: #263b36;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #00856f;
            background: white;
            box-shadow: 0 0 0 3px rgba(0,133,111,0.10);
        }

        .password-input {
            padding-right: 52px !important;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            color: #82918b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: #00856f;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .forgot-password {
            text-align: right;
            margin-top: -7px;
            margin-bottom: 24px;
        }

        .forgot-password a {
            color: #00856f;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }

        .forgot-password a:hover,
        .register-link a:hover {
            text-decoration: underline;
        }

        /* BUTTON */
        .login-button {
            width: 100%;
            height: 49px;
            background: linear-gradient(135deg, #00745f, #009477);
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 5px 14px rgba(0,107,89,0.18);
            transition: 0.2s;
        }

        .login-button:hover {
            background: linear-gradient(135deg, #005b4b, #007d65);
            transform: translateY(-1px);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #84918d;
            line-height: 1.7;
        }

        .register-link a {
            color: #00856f;
            font-weight: bold;
            text-decoration: none;
        }

        .footer {
            text-align: center;
            margin-top: 38px;
            padding-top: 18px;
            border-top: 1px solid #edf1ef;
            color: #a0aaa6;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 750px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                max-width: 460px;
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .login-banner {
                padding: 25px 28px;
            }

            .banner-content {
                margin: 30px 0 20px;
            }

            .banner-content h1 {
                font-size: 25px;
            }

            .banner-content p {
                font-size: 12px;
            }

            .banner-features {
                display: none;
            }

            .login-panel {
                padding: 35px 28px 25px;
            }

            .login-heading h2 {
                font-size: 25px;
            }

            .footer {
                margin-top: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        {{-- BAGIAN KIRI --}}
        <section class="login-banner">

            <div class="brand">
                <div class="brand-icon">⚡</div>

                <div>
                    <h2>EVChargeHub</h2>
                    <p>Charge Today, Greener Tomorrow</p>
                </div>
            </div>

            <div class="banner-content">
                <h1>Selamat Datang di Masa Depan Mobilitas Listrik.</h1>

                <p>
                    Temukan dan kelola charging station dengan lebih mudah.
                    Nikmati pengalaman pengisian daya kendaraan listrik
                    yang praktis, aman, dan efisien bersama EVChargeHub.
                </p>
            </div>

            <div class="banner-features">
                <div class="feature">
                    <div class="feature-icon">📍</div>
                    Temukan lokasi charging station
                </div>

                <div class="feature">
                    <div class="feature-icon">⚡</div>
                    Pantau status charger
                </div>

                <div class="feature">
                    <div class="feature-icon">🔋</div>
                    Kelola pengisian daya kendaraan
                </div>
            </div>

        </section>

        {{-- BAGIAN KANAN --}}
        <section class="login-panel">

            <div class="login-heading">
                <div class="welcome-text">EVChargeHub Account</div>
                <h2>Masuk ke Akun</h2>
                <p>
                    Silakan masukkan username dan password
                    untuk melanjutkan ke akun EVChargeHub Anda.
                </p>
            </div>

            {{-- PESAN ERROR --}}
            @if ($errors->any())
                <div class="error-message">
                    <strong>Login gagal!</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Lihat password"
                            aria-pressed="false"
                        >
                            <svg id="eyeIcon" viewBox="0 0 24 24">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Akun
                </button>

                <div class="register-link">
                    Belum punya akun?
                    <a href="{{ route('register') }}">
                        Daftar sebagai Pengemudi / Customer
                    </a>
                </div>

            </form>

            <div class="footer">
                © {{ date('Y') }} EVChargeHub. All Rights Reserved.
            </div>

        </section>

    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const isPasswordHidden = passwordInput.type === 'password';

            passwordInput.type = isPasswordHidden ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-label',
                isPasswordHidden ? 'Sembunyikan password' : 'Lihat password'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                isPasswordHidden ? 'true' : 'false'
            );

            if (isPasswordHidden) {
                eyeIcon.innerHTML = `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.9"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"/>
                `;
            } else {
                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        });
    </script>

</body>
</html>

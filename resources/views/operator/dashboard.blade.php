
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Operator - EVChargeHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7f7;
            color: #263238;
        }

        /* =========================
           LAYOUT
        ========================= */

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            width: 285px;
            min-height: 100vh;
            background: linear-gradient(
                180deg,
                #006b59 0%,
                #005747 55%,
                #00453b 100%
            );
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 100;
        }

        .sidebar-header {
            height: 110px;
            display: flex;
            align-items: center;
            padding: 25px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .logo-circle {
            width: 54px;
            height: 54px;
            min-width: 54px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #006b59;
            font-weight: bold;
            font-size: 18px;
        }

        .logo-text h2 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .logo-text p {
            font-size: 11px;
            opacity: 0.85;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 25px 24px 10px;
            color: rgba(255,255,255,0.6);
        }

        /* MENU UTAMA */

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            width: calc(100% - 24px);
            min-height: 56px;
            padding: 13px 22px;
            margin: 4px 12px;
            border-radius: 9px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.2s ease;
            font-family: inherit;
            box-sizing: border-box;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.10);
        }

        .menu-item.active {
            background: rgba(255,255,255,0.16);
            font-weight: bold;
        }

        .menu-icon {
            width: 30px;
            min-width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-icon svg {
            width: 21px;
            height: 21px;
            stroke: white;
        }

        .menu-label {
            flex: 1;
            min-width: 0;
        }

        /* =========================
           DROPDOWN CHARGING
        ========================= */

        .menu-group {
            width: auto;
            margin: 4px 12px;
        }

        .menu-group > summary {
            list-style: none;
            cursor: pointer;
            user-select: none;
        }

        .menu-group > summary::-webkit-details-marker {
            display: none;
        }

        .menu-group > summary::marker {
            content: "";
        }

        /* Tombol Charging dibuat sejajar dengan menu lain */
        .menu-group > summary.menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            min-height: 56px;
            margin: 0;
            padding: 13px 22px;
            border-radius: 9px;
            color: white;
            font-size: 14px;
            font-family: inherit;
            text-decoration: none;
            box-sizing: border-box;
        }

        .menu-group > summary.menu-item:hover {
            background: rgba(255,255,255,0.10);
        }

        .menu-group > summary.menu-item.active {
            background: rgba(255,255,255,0.16);
            font-weight: bold;
        }

        .menu-group > summary .menu-icon {
            width: 30px;
            min-width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-group > summary .menu-icon svg {
            width: 21px;
            height: 21px;
            stroke: white;
        }

        .menu-group > summary .menu-label {
            flex: 1;
            min-width: 0;
        }

        /* Panah dropdown */
        .menu-group > summary .menu-chevron {
            width: 16px;
            min-width: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            font-size: 14px;
            transition: transform 0.2s ease;
        }

        .menu-group[open] > summary .menu-chevron {
            transform: rotate(180deg);
        }

        /* Submenu */
        .menu-group .submenu {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin: 5px 0 10px 65px;
            padding-left: 12px;
            border-left: 2px solid rgba(255,255,255,0.25);
        }

        .menu-group .submenu-item {
            display: flex;
            align-items: center;
            min-height: 40px;
            padding: 10px 12px;
            margin: 0;
            border-radius: 7px;
            color: rgba(255,255,255,0.80);
            text-decoration: none;
            font-size: 13px;
            line-height: 1.4;
            transition: background 0.2s ease;
        }

        .menu-group .submenu-item:hover {
            background: rgba(255,255,255,0.10);
            color: white;
        }

        .menu-group .submenu-item.active {
            background: rgba(255,255,255,0.16);
            color: white;
            font-weight: bold;
        }

        /* =========================
        LOGOUT
        ========================= */

        .logout-form {
            margin: 4px 12px 20px;
            padding: 0;
            width: auto;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 13px;

            width: 100%;
            margin: 0;
            padding: 13px 22px;

            border: none;
            border-radius: 9px;
            background: transparent;

            color: white;
            font-family: inherit;
            font-size: 14px;
            text-align: left;

            cursor: pointer;
            transition: background 0.2s ease;
            appearance: none;
        }

        .logout-button:hover {
            background: rgba(255,255,255,0.10);
        }

        .logout-button .menu-icon {
            width: 30px;
            min-width: 30px;
            height: 30px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-button .menu-icon svg {
            width: 21px;
            height: 21px;
            stroke: white;
        }

        .logout-button .menu-label {
            display: block;
            line-height: 1.4;
        }

        /* =========================
           MAIN
        ========================= */

        .main {
            margin-left: 285px;
            width: calc(100% - 285px);
            min-height: 100vh;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            height: 84px;
            background: white;
            border-bottom: 1px solid #e5e9e8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .topbar-title h1 {
            font-size: 22px;
            color: #263b36;
            margin-bottom: 4px;
        }

        .topbar-title p {
            font-size: 13px;
            color: #82908c;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            background: #006b59;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-info strong {
            display: block;
            font-size: 14px;
            color: #263b36;
        }

        .user-info span {
            font-size: 12px;
            color: #82908c;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            padding: 30px 32px 50px;
        }

        .welcome {
            background: linear-gradient(
                135deg,
                #006b59,
                #00856f
            );
            border-radius: 16px;
            padding: 25px 28px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 7px;
        }

        .welcome p {
            font-size: 13px;
            opacity: 0.9;
        }

        /* =========================
           STAT CARDS
        ========================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            border: 1px solid #e5e9e8;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #e8f5f1;
            color: #006b59;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .stat-label {
            color: #7a8884;
            font-size: 13px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #263b36;
        }

        /* =========================
        TWO COLUMN
        ========================= */

        .two-column {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
            align-items: stretch;
            min-width: 0;
        }

        .two-column > .card {
            min-width: 0;
            min-height: 0;
        }

        .card {
            background: white;
            border-radius: 14px;
            border: 1px solid #e5e9e8;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 22px;
            border-bottom: 1px solid #edf0ef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-size: 16px;
            color: #263b36;
        }

        .card-header span {
            font-size: 12px;
            color: #82908c;
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            font-size: 11px;
            color: #7a8884;
            padding: 13px 20px;
            background: #fafbfb;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 15px 20px;
            border-top: 1px solid #edf0ef;
            font-size: 13px;
            color: #42514d;
        }

        td strong {
            color: #263b36;
        }

        /* =========================
           STATUS
        ========================= */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-tersedia {
            color: #16865d;
            background: #e8f7ef;
        }

        .status-digunakan {
            color: #d17b00;
            background: #fff4df;
        }

        .status-offline {
            color: #66727a;
            background: #eef1f2;
        }

        .status-rusak {
            color: #c43e3e;
            background: #fdecec;
        }


        /* =========================
        CHARGER STATUS
        ========================= */

        /* Kotak Status Charger memiliki tinggi tetap */
        .charger-status-card {
            height: 430px;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        /* Header tidak ikut mengecil atau tergulung */
        .charger-status-card .card-header {
            flex-shrink: 0;
        }

        /* Scroll hanya berlaku pada daftar charger */
        .charger-list {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 10px 20px 18px;
        }

        /* Tampilan scrollbar */
        .charger-list::-webkit-scrollbar {
            width: 7px;
        }

        .charger-list::-webkit-scrollbar-track {
            background: #f1f5f4;
            border-radius: 10px;
        }

        .charger-list::-webkit-scrollbar-thumb {
            background: #b8cbc5;
            border-radius: 10px;
        }

        .charger-list::-webkit-scrollbar-thumb:hover {
            background: #829e95;
        }

        .charger-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid #edf0ef;
            min-height: 65px;
        }

        .charger-item:last-child {
            border-bottom: none;
        }

        .charger-info {
            min-width: 0;
        }

        .charger-info strong {
            display: block;
            font-size: 13px;
            color: #263b36;
            margin-bottom: 4px;
        }

        .charger-info span {
            font-size: 11px;
            color: #82908c;
        }

        .charger-item .status {
            flex-shrink: 0;
        }

        .charger-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid #edf0ef;
        }

        .charger-item:last-child {
            border-bottom: none;
        }

        .charger-info strong {
            display: block;
            font-size: 13px;
            color: #263b36;
            margin-bottom: 4px;
        }

        .charger-info span {
            font-size: 11px;
            color: #82908c;
        }

        /* =========================
           EMPTY
        ========================= */

        .empty {
            text-align: center;
            padding: 40px 20px;
            color: #82908c;
            font-size: 13px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .two-column {
                grid-template-columns: 1fr;
            }

            .charger-status-card {
            height: 430px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 500px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .sidebar-header {
                padding: 15px;
            }

            .logo-text h2 {
                font-size: 15px;
            }

            .logo-text p {
                font-size: 9px;
            }

            .menu-item {
                padding: 11px 12px;
                font-size: 12px;
            }

            /* Pastikan dropdown tetap sejajar pada layar kecil */
            .menu-group > summary.menu-item {
                padding: 11px 12px;
                font-size: 12px;
            }

            .menu-group .submenu {
                margin-left: 55px;
            }

            .menu-group .submenu-item {
                font-size: 12px;
            }

            .topbar-title h1 {
                font-size: 17px;
            }

            .topbar-title p {
                font-size: 11px;
            }

            .user-info {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="sidebar">

        <div class="sidebar-header">

            <div class="logo-circle">
                EV
            </div>

            <div class="logo-text">
                <h2>EVChargeHub</h2>
                <p>Charge Today, Greener Tomorrow</p>
            </div>

        </div>

        <div class="menu-title">
            MENU UTAMA
        </div>

        {{-- Dashboard --}}
        <a href="{{ route('operator.dashboard') }}"
           class="menu-item {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}">

            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M3 10.5L12 3l9 7.5"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                    <path d="M5 9.5V21h14V9.5"
                          stroke-width="2"
                          stroke-linejoin="round"/>
                    <path d="M9 21v-7h6v7"
                          stroke-width="2"/>
                </svg>
            </span>

            <span class="menu-label">Dashboard</span>
        </a>

        <div class="menu-title">
            OPERASIONAL
        </div>

        {{-- Charging Station --}}
        <a href="{{ route('operator.stations') }}"
           class="menu-item {{ request()->routeIs('operator.stations') ? 'active' : '' }}">

            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 21s7-6.1 7-12A7 7 0 0 0 5 9c0 5.9 7 12 7 12z"
                          stroke-width="2"/>
                    <circle cx="12" cy="9" r="2.5"
                            stroke-width="2"/>
                </svg>
            </span>

            <span class="menu-label">Charging Station</span>
        </a>

        {{-- Dropdown Charging --}}
        <details class="menu-group"
            {{ request()->routeIs('operator.chargers', 'operator.charger-status') ? 'open' : '' }}>

            <summary class="menu-item {{ request()->routeIs('operator.chargers', 'operator.charger-status') ? 'active' : '' }}">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z"
                              stroke-width="2"
                              stroke-linejoin="round"
                              stroke-linecap="round"/>
                    </svg>
                </span>

                <span class="menu-label">Charging</span>

                <span class="menu-chevron">⌄</span>

            </summary>

            <div class="submenu">

                {{-- Data Charger --}}
                <a href="{{ route('operator.chargers') }}"
                   class="submenu-item {{ request()->routeIs('operator.chargers') ? 'active' : '' }}">
                    Data Charger
                </a>

                {{-- Monitoring Charging --}}
                <a href="{{ route('operator.charger-status') }}"
                   class="submenu-item {{ request()->routeIs('operator.charger-status') ? 'active' : '' }}">
                    Monitoring Charging
                </a>

            </div>

        </details>

        {{-- Sesi Charging --}}
        <a href="{{ route('operator.sessions') }}"
           class="menu-item {{ request()->routeIs('operator.sessions') ? 'active' : '' }}">

            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M6 3h12v18H6z"
                          stroke-width="2"/>
                    <path d="M9 7h6M9 11h6M9 15h4"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <span class="menu-label">Sesi Charging</span>
        </a>

        {{-- Riwayat Charging --}}
        <a href="{{ route('operator.history') }}"
           class="menu-item {{ request()->routeIs('operator.history') ? 'active' : '' }}">

            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="8"
                            stroke-width="2"/>
                    <path d="M12 7v5l3 2"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <span class="menu-label">Riwayat Charging</span>
        </a>

        {{-- Laporan Kerusakan --}}
        <a href="{{ route('operator.charger-reports.index') }}"
           class="menu-item {{ request()->routeIs('operator.charger-reports.*') ? 'active' : '' }}">

            <span class="menu-icon">🔧</span>

            <span class="menu-label">Laporan Kerusakan</span>
        </a>

        <div class="menu-title">
            LAPORAN
        </div>

        {{-- Laporan Penggunaan Charger --}}
        <a href="{{ route('operator.report') }}"
           class="menu-item {{ request()->routeIs('operator.report') ? 'active' : '' }}">

            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 19V5M4 19h17"
                          stroke-width="2"
                          stroke-linecap="round"/>

                    <path d="M7 15l4-4 3 2 5-6"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </span>

            <span class="menu-label">Laporan</span>
        </a>

        <div class="menu-title">
            AKUN
        </div>

        {{-- Profil --}}
        <a href="{{ route('operator.profile') }}"
           class="menu-item {{ request()->routeIs('operator.profile') ? 'active' : '' }}">

            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="8" r="4"
                            stroke-width="2"/>
                    <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"
                          stroke-width="2"
                          stroke-linecap="round"/>
                </svg>
            </span>

            <span class="menu-label">Profil</span>
        </a>

        {{-- Logout --}}
        <form method="POST"
            action="{{ route('logout') }}"
            class="logout-form">

            @csrf

            <button type="submit" class="logout-button">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M10 17l5-5-5-5"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>

                        <path d="M15 12H3"
                            stroke-width="2"
                            stroke-linecap="round"/>

                        <path d="M21 3v18"
                            stroke-width="2"
                            stroke-linecap="round"/>
                    </svg>
                </span>

                <span class="menu-label">Logout</span>

            </button>

        </form>

    </aside>


    <!-- =========================
         MAIN
    ========================== -->

    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-title">

                <h1>Dashboard Operator</h1>

                <p>
                    Pantau aktivitas charging station secara real-time
                </p>

            </div>

            <div class="profile">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>

                <div class="user-info">

                    <strong>
                        {{ auth()->user()->nama }}
                    </strong>

                    <span>
                        Operator
                    </span>

                </div>

            </div>

        </header>


        <!-- CONTENT -->
        <section class="content">

            <!-- WELCOME -->
            <div class="welcome">

                <h2>
                    Selamat datang, {{ auth()->user()->nama }}!
                </h2>

                <p>
                    Berikut ringkasan kondisi charging station dan aktivitas
                    charging saat ini.
                </p>

            </div>


            <!-- =========================
                 STATISTICS
            ========================== -->

            <div class="stats-grid">

                <!-- TOTAL STATION -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Total Station
                        </span>

                        <div class="stat-icon">
                            📍
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $totalStations }}
                    </div>

                </div>


                <!-- TOTAL CHARGER -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Total Charger
                        </span>

                        <div class="stat-icon">
                            ⚡
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $totalChargers }}
                    </div>

                </div>


                <!-- AVAILABLE -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Charger Tersedia
                        </span>

                        <div class="stat-icon">
                            ✓
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $availableChargers }}
                    </div>

                </div>


                <!-- USED -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Charger Digunakan
                        </span>

                        <div class="stat-icon">
                            ⚡
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $usedChargers }}
                    </div>

                </div>


                <!-- ACTIVE CHARGING -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Charging Berlangsung
                        </span>

                        <div class="stat-icon">
                            🔋
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $activeCharging }}
                    </div>

                </div>


                <!-- COMPLETED -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Charging Selesai
                        </span>

                        <div class="stat-icon">
                            ✓
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $completedCharging }}
                    </div>

                </div>


                <!-- OFFLINE -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Charger Offline
                        </span>

                        <div class="stat-icon">
                            ○
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $offlineChargers }}
                    </div>

                </div>


                <!-- DAMAGED -->
                <div class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Charger Rusak
                        </span>

                        <div class="stat-icon">
                            !
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $damagedChargers }}
                    </div>

                </div>

            </div>


            <!-- =========================
                 ACTIVE CHARGING + CHARGER
            ========================== -->

            <div class="two-column">

                <!-- ACTIVE CHARGING -->
                <div class="card">

                    <div class="card-header">

                        <h3>
                            Charging Sedang Berlangsung
                        </h3>

                        <span>
                            {{ $activeCharging }} sesi aktif
                        </span>

                    </div>


                    @if($activeSessions->count() > 0)

                        <div class="table-wrapper">

                            <table>

                                <thead>
                                    <tr>
                                        <th>Pengemudi</th>
                                        <th>Kendaraan</th>
                                        <th>Charger</th>
                                        <th>Mulai</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                @foreach($activeSessions as $session)

                                    <tr>

                                        <td>
                                            <strong>
                                                {{ $session->user->nama ?? '-' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $session->vehicle->merek ?? '-' }}
                                            {{ $session->vehicle->model ?? '' }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $session->charger->kode_perangkat ?? '-' }}
                                            </strong>
                                        </td>

                                        <td>
                                            @if($session->waktu_mulai)
                                                {{ $session->waktu_mulai->format('d/m/Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>

                                            <span class="status status-digunakan">

                                                <span class="status-dot"></span>

                                                Berlangsung

                                            </span>

                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty">
                            Tidak ada charging yang sedang berlangsung.
                        </div>

                    @endif

                </div>


               <!-- CHARGER STATUS -->
                <div class="card charger-status-card">

                    <div class="card-header">

                        <h3>
                            Status Charger
                        </h3>

                        <span>
                            {{ $totalChargers }} charger
                        </span>

                    </div>

                    <div class="charger-list">

                        @forelse($chargers as $charger)

                            <div class="charger-item">

                                <div class="charger-info">

                                    <strong>
                                        {{ $charger->kode_perangkat }}
                                    </strong>

                                    <span>
                                        {{ $charger->location->nama_lokasi ?? 'Station tidak tersedia' }}
                                    </span>

                                </div>

                                @if($charger->status === 'tersedia')

                                    <span class="status status-tersedia">
                                        <span class="status-dot"></span>
                                        Tersedia
                                    </span>

                                @elseif($charger->status === 'digunakan')

                                    <span class="status status-digunakan">
                                        <span class="status-dot"></span>
                                        Digunakan
                                    </span>

                                @elseif($charger->status === 'offline')

                                    <span class="status status-offline">
                                        <span class="status-dot"></span>
                                        Offline
                                    </span>

                                @elseif($charger->status === 'rusak')

                                    <span class="status status-rusak">
                                        <span class="status-dot"></span>
                                        Rusak
                                    </span>

                                @else

                                    <span class="status status-offline">
                                        <span class="status-dot"></span>
                                        {{ ucfirst($charger->status ?? 'Tidak diketahui') }}
                                    </span>

                                @endif

                            </div>

                        @empty

                            <div class="empty">
                                Belum ada charger.
                            </div>

                        @endforelse

                    </div>

                </div>
        </section>

    </main>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - EVChargeHub</title>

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

        a {
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        /* =========================
           LAYOUT
        ========================= */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR (SELARAS USER & OPERATOR)
        ========================= */
        .sidebar {
            width: 285px;
            min-height: 100vh;
            height: 100vh;
            background: linear-gradient(
                180deg,
                #006b59 0%,
                #005747 52%,
                #00453b 100%
            );
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.08);
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.25) transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 10px;
        }

        .sidebar-header {
            min-height: 106px;
            display: flex;
            align-items: center;
            padding: 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(0, 91, 75, 0.55);
            flex-shrink: 0;
        }

        .logo-circle {
            width: 52px;
            height: 52px;
            min-width: 52px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #006b59;
            font-weight: bold;
            font-size: 18px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .logo-text h2 {
            font-size: 18px;
            margin-bottom: 4px;
            color: white;
        }

        .logo-text p {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.78);
        }

        .sidebar-nav {
            padding: 8px 0 24px;
            flex: 1;
        }

        .menu-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 20px 24px 8px;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            width: calc(100% - 24px);
            min-height: 48px;
            padding: 11px 18px;
            margin: 4px 12px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            font-size: 13.5px;
            transition: background 0.2s ease, transform 0.15s ease;
            box-sizing: border-box;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.18);
            color: white;
            font-weight: bold;
            box-shadow: inset 3px 0 0 #27e091;
        }

        .menu-icon {
            width: 28px;
            min-width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-icon svg {
            width: 20px;
            height: 20px;
            stroke: white;
        }

        .menu-label {
            flex: 1;
            min-width: 0;
        }

        /* =========================
           DROPDOWN GROUP SIDEBAR
        ========================= */
        .menu-group {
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

        .menu-group > summary.menu-item {
            width: 100%;
            margin: 0;
            padding: 11px 18px;
        }

        .menu-group > summary .menu-chevron {
            margin-left: auto;
            font-size: 13px;
            transition: transform 0.2s ease;
            opacity: 0.85;
        }

        .menu-group[open] > summary .menu-chevron {
            transform: rotate(180deg);
        }

        .menu-group .submenu {
            display: flex;
            flex-direction: column;
            gap: 3px;
            margin: 5px 0 8px 42px;
            padding-left: 12px;
            border-left: 2px solid rgba(255, 255, 255, 0.24);
        }

        .menu-group .submenu-item {
            display: flex;
            align-items: center;
            padding: 9px 12px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            font-size: 13px;
            line-height: 1.35;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .menu-group .submenu-item:hover {
            background: rgba(255, 255, 255, 0.11);
            color: white;
        }

        .menu-group .submenu-item.active {
            background: rgba(255, 255, 255, 0.18);
            color: white;
            font-weight: bold;
        }

        /* LOGOUT */
        .logout-form {
            margin: 6px 12px 16px;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            min-height: 48px;
            padding: 11px 18px;
            border: none;
            border-radius: 10px;
            background: transparent;
            color: #ffe4e4;
            font-size: 13.5px;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        .logout-button .menu-icon svg {
            stroke: #ffe4e4;
        }

        /* =========================
           MAIN & TOPBAR
        ========================= */
        .main {
            margin-left: 285px;
            width: calc(100% - 285px);
            min-height: 100vh;
        }

        .topbar {
            min-height: 84px;
            background: white;
            border-bottom: 1px solid #e5e9e8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 32px;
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
            flex-shrink: 0;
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
            font-size: 16px;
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
           CONTENT & KOMPONEN UMUM
        ========================= */
        .content {
            padding: 30px 32px 50px;
        }

        .welcome {
            background: linear-gradient(135deg, #006b59, #00856f);
            border-radius: 16px;
            padding: 25px 28px;
            color: white;
            margin-bottom: 24px;
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 13.5px;
            opacity: 0.92;
            line-height: 1.6;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            border: 1px solid #e5e9e8;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
            min-width: 0;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .stat-label {
            color: #7a8884;
            font-size: 13px;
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
            flex-shrink: 0;
        }

        .stat-number {
            font-size: 26px;
            font-weight: bold;
            color: #263b36;
            overflow-wrap: anywhere;
        }

        .card {
            background: white;
            border-radius: 14px;
            border: 1px solid #e5e9e8;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            margin-bottom: 22px;
        }

        .card-header {
            padding: 20px 22px;
            border-bottom: 1px solid #edf0ef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .card-header h3 {
            font-size: 16px;
            color: #263b36;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 12px;
            color: #82908c;
        }

        .card-body {
            padding: 22px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table.admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.admin-table th {
            text-align: left;
            font-size: 11px;
            color: #7a8884;
            padding: 13px 18px;
            background: #fafbfb;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        table.admin-table td {
            padding: 14px 18px;
            border-top: 1px solid #edf0ef;
            font-size: 13px;
            color: #42514d;
            vertical-align: middle;
        }

        table.admin-table tbody tr:hover {
            background: #f8fbfa;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .btn-primary-ev {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 16px;
            border: none;
            border-radius: 8px;
            background: #006b59;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease;
            white-space: nowrap;
        }

        .btn-primary-ev:hover {
            background: #005244;
        }

        .btn-secondary-ev {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 14px;
            border: 1px solid #d5dfdc;
            border-radius: 8px;
            background: white;
            color: #42514d;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-secondary-ev:hover {
            border-color: #006b59;
            color: #006b59;
            background: #f0f8f5;
        }

        .badge-ev {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-green { background: #e8f7ef; color: #16865d; }
        .badge-amber { background: #fff4df; color: #d17b00; }
        .badge-red { background: #fdecec; color: #c43e3e; }
        .badge-gray { background: #eef1f2; color: #66727a; }
        .badge-purple { background: #ede9fe; color: #6d28d9; }
        .badge-blue { background: #e0f2fe; color: #0369a1; }

        .filter-bar-ev {
            padding: 16px 22px;
            background: #f8fbfa;
            border-bottom: 1px solid #edf0ef;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-bar-ev input,
        .filter-bar-ev select {
            height: 38px;
            padding: 0 12px;
            border: 1px solid #d5dfdc;
            border-radius: 8px;
            font-size: 13px;
            background: white;
            color: #263b36;
            outline: none;
        }

        .filter-bar-ev input:focus,
        .filter-bar-ev select:focus {
            border-color: #006b59;
            box-shadow: 0 0 0 3px rgba(0, 107, 89, 0.12);
        }

        .pagination-box {
            padding: 16px 22px;
            border-top: 1px solid #edf0ef;
        }

        .pagination-box nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination-box nav p {
            font-size: 12px;
            color: #82908c;
        }

        .pagination-box nav a,
        .pagination-box nav span[aria-current="page"] > span,
        .pagination-box nav span[aria-disabled="true"] > span {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dce5e2;
            border-radius: 8px;
            background: white;
            color: #006b59;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .pagination-box nav span[aria-current="page"] > span {
            background: #006b59;
            border-color: #006b59;
            color: white;
        }

        .pagination-box nav svg {
            width: 15px;
            height: 15px;
        }

        @media (max-width: 1150px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 780px) {
            .sidebar {
                width: 230px;
            }

            .main {
                margin-left: 230px;
                width: calc(100% - 230px);
            }

            .topbar {
                padding: 15px 20px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .user-info {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
@php
    $isStationGroup = request()->routeIs(
        'admin.stations.*',
        'admin.chargers.*',
        'admin.charger-status.*',
        'admin.station-status.*',
        'admin.tariffs.*'
    );
    $isChargingGroup = request()->routeIs('admin.monitoring.*');
    $isReportGroup = request()->routeIs('admin.reports.*');
    $reportTab = request()->query('tab', 'pendapatan');
    $isUserOperatorGroup = request()->routeIs('admin.users.*', 'admin.operators.*');
    $isSecurityGroup = request()->routeIs('admin.roles.*', 'admin.audit-logs.*');
@endphp

<div class="layout">
    {{-- SIDEBAR ADMIN TERKELOMPOK --}}
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-circle">EV</div>
            <div class="logo-text">
                <h2>EVChargeHub</h2>
                <p>Admin Control Panel</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            {{-- 1. DASHBOARD --}}
            <div class="menu-title">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M3 10.5L12 3l9 7.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 9.5V21h14V9.5" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M9 21v-7h6v7" stroke-width="2"/>
                    </svg>
                </span>
                <span class="menu-label">Dashboard Admin</span>
            </a>

            {{-- 2. OPERASIONAL (GROUP DROPDOWN) --}}
            <div class="menu-title">Operasional</div>

            {{-- Charging Station --}}
            <details class="menu-group" {{ $isStationGroup ? 'open' : '' }}>
                <summary class="menu-item {{ $isStationGroup ? 'active' : '' }}">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s7-6.1 7-12A7 7 0 0 0 5 9c0 5.9 7 12 7 12z" stroke-width="2"/>
                            <circle cx="12" cy="9" r="2.5" stroke-width="2"/>
                        </svg>
                    </span>
                    <span class="menu-label">Charging Station</span>
                    <span class="menu-chevron">⌄</span>
                </summary>
                <div class="submenu">
                    <a href="{{ route('admin.stations.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.stations.*') ? 'active' : '' }}">
                        Kelola Charging Station
                    </a>
                    <a href="{{ route('admin.chargers.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.chargers.index') ? 'active' : '' }}">
                        Kelola Data Charger
                    </a>
                    <a href="{{ route('admin.charger-status.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.charger-status.*') ? 'active' : '' }}">
                        Monitor Status Charger
                    </a>
                    <a href="{{ route('admin.station-status.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.station-status.*') ? 'active' : '' }}">
                        Kelola Status Station
                    </a>
                    <a href="{{ route('admin.tariffs.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.tariffs.*') ? 'active' : '' }}">
                        Kelola Tarif Charging
                    </a>
                </div>
            </details>

            {{-- Charging --}}
            <details class="menu-group" {{ $isChargingGroup ? 'open' : '' }}>
                <summary class="menu-item {{ $isChargingGroup ? 'active' : '' }}">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">Charging</span>
                    <span class="menu-chevron">⌄</span>
                </summary>
                <div class="submenu">
                    <a href="{{ route('admin.monitoring.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}">
                        Monitor Sesi Charging
                    </a>
                </div>
            </details>

            {{-- Laporan --}}
            <details class="menu-group" {{ $isReportGroup ? 'open' : '' }}>
                <summary class="menu-item {{ $isReportGroup ? 'active' : '' }}">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M4 19V5M4 19h17" stroke-width="2" stroke-linecap="round"/>
                            <path d="M7 15l4-4 3 2 5-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">Laporan</span>
                    <span class="menu-chevron">⌄</span>
                </summary>
                <div class="submenu">
                    <a href="{{ route('admin.reports.index', ['tab' => 'pendapatan']) }}"
                       class="submenu-item {{ $isReportGroup && $reportTab === 'pendapatan' ? 'active' : '' }}">
                        Laporan Pendapatan
                    </a>
                    <a href="{{ route('admin.reports.index', ['tab' => 'penggunaan']) }}"
                       class="submenu-item {{ $isReportGroup && $reportTab === 'penggunaan' ? 'active' : '' }}">
                        Laporan Penggunaan Charger
                    </a>
                    <a href="{{ route('admin.reports.index', ['tab' => 'gangguan']) }}"
                       class="submenu-item {{ $isReportGroup && $reportTab === 'gangguan' ? 'active' : '' }}">
                        Laporan Gangguan Charger
                    </a>
                </div>
            </details>

            {{-- 3. PENGGUNA, HAK AKSES & KEAMANAN --}}
            <div class="menu-title">Pengguna &amp; Keamanan</div>

            {{-- User & Operator --}}
            <details class="menu-group" {{ $isUserOperatorGroup ? 'open' : '' }}>
                <summary class="menu-item {{ $isUserOperatorGroup ? 'active' : '' }}">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="9" cy="8" r="3.5" stroke-width="2"/>
                            <path d="M2 20c0-3.5 3.1-6 7-6s7 2.5 7 6" stroke-width="2" stroke-linecap="round"/>
                            <circle cx="17.5" cy="9.5" r="2.5" stroke-width="2"/>
                            <path d="M18 14.5c2.4.5 4 2.3 4 5.5" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">User &amp; Operator</span>
                    <span class="menu-chevron">⌄</span>
                </summary>
                <div class="submenu">
                    <a href="{{ route('admin.users.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        Kelola User
                    </a>
                    <a href="{{ route('admin.operators.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.operators.*') ? 'active' : '' }}">
                        Kelola Operator
                    </a>
                </div>
            </details>

            {{-- Hak Akses & Keamanan --}}
            <details class="menu-group" {{ $isSecurityGroup ? 'open' : '' }}>
                <summary class="menu-item {{ $isSecurityGroup ? 'active' : '' }}">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M9.5 12l1.8 1.8L15 10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">Hak Akses &amp; Keamanan</span>
                    <span class="menu-chevron">⌄</span>
                </summary>
                <div class="submenu">
                    <a href="{{ route('admin.roles.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                        Kelola Role &amp; Hak Akses
                    </a>
                    <a href="{{ route('admin.audit-logs.index') }}"
                       class="submenu-item {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                        Audit Log Sistem
                    </a>
                </div>
            </details>

            {{-- 4. PEMBAYARAN & FEEDBACK --}}
            <div class="menu-title">Transaksi &amp; Feedback</div>

            <a href="{{ route('admin.payments.index') }}"
               class="menu-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="2" y="5" width="20" height="14" rx="2" stroke-width="2"/>
                        <path d="M2 10h20" stroke-width="2"/>
                    </svg>
                </span>
                <span class="menu-label">Kelola Refund Pembayaran</span>
            </a>

            <a href="{{ route('admin.reviews.index') }}"
               class="menu-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2l1.1-6.2L3 9.6l6.2-.9L12 3z" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="menu-label">Kelola Rating &amp; Ulasan</span>
            </a>

            {{-- 5. AKUN --}}
            <div class="menu-title">Akun</div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-button">
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M10 17l5-5-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M15 12H3" stroke-width="2" stroke-linecap="round"/>
                            <path d="M21 3v18" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="menu-label">Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="topbar-title">
                <h1>@yield('page-title', 'Dashboard Admin')</h1>
                <p>@yield('page-subtitle', 'Panel pengelolaan sistem EVChargeHub')</p>
            </div>

            <div class="profile">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}
                </div>
                <div class="user-info">
                    <strong>{{ auth()->user()->nama ?? 'Admin' }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>
</div>

@stack('scripts')
</body>
</html>

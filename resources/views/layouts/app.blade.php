<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Factures') — FactuPro Démo</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    {{-- PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#16a34a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="FactuPro Démo">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --green-50: #f0fdf4;
            --green-100: #dcfce7;
            --green-200: #bbf7d0;
            --green-400: #4ade80;
            --green-500: #22c55e;
            --green-600: #16a34a;
            --green-700: #15803d;
            --green-800: #166534;
            --green-900: #14532d;
            --green-950: #052e16;
            --sidebar-w: 260px;
            --topbar-h: 64px;
            --radius: 12px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, .06), 0 1px 2px rgba(0, 0, 0, .04);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, .08);
        }

        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: #f4f7f4;
            min-height: 100vh;
            color: #1a2e1a;
        }

        /* ─── SIDEBAR ─────────────────────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            width: var(--sidebar-w);
            height: 100vh;
            background: linear-gradient(180deg, var(--green-950) 0%, var(--green-900) 60%, var(--green-800) 100%);
            display: flex;
            flex-direction: column;
            transition: transform .3s cubic-bezier(.4, 0, .2, 1);
            overflow: hidden;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            flex-shrink: 0;
        }

        .sidebar-brand .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--green-600);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #fff;
            font-weight: 800;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-name {
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
            line-height: 1.2;
        }

        .sidebar-brand .brand-sub {
            color: rgba(255, 255, 255, .45);
            font-size: .72rem;
        }

        /* Nav groups */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 12px 0;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .15);
            border-radius: 2px;
        }

        .nav-section-label {
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .08em;
            color: rgba(255, 255, 255, .3);
            text-transform: uppercase;
            padding: 16px 10px 6px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, .65);
            padding: 10px 12px;
            border-radius: 9px;
            font-size: .875rem;
            font-weight: 500;
            transition: all .2s;
            position: relative;
            margin-bottom: 2px;
        }

        .sidebar .nav-link .nav-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .06);
            transition: background .2s;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .07);
        }

        .sidebar .nav-link:hover .nav-icon {
            background: rgba(255, 255, 255, .12);
        }

        .sidebar .nav-link.active {
            color: #fff;
            background: var(--green-700);
            box-shadow: 0 2px 12px rgba(21, 128, 61, .4);
        }

        .sidebar .nav-link.active .nav-icon {
            background: rgba(255, 255, 255, .2);
        }

        /* Sidebar user footer */
        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255, 255, 255, .08);
            flex-shrink: 0;
        }

        .sidebar-footer .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--green-600);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .sidebar-footer .user-name {
            font-size: .8rem;
            font-weight: 600;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-footer .user-role {
            font-size: .68rem;
            color: rgba(255, 255, 255, .4);
            text-transform: capitalize;
        }

        /* ─── MAIN CONTENT ─────────────────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ─── TOP BAR ───────────────────────────────────────────────── */
        .topbar {
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e8f5e9;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-breadcrumb {
            font-size: .82rem;
            color: #6b8c6b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-breadcrumb .bc-sep {
            color: #c3d9c3;
        }

        .topbar-breadcrumb .bc-current {
            color: var(--green-700);
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* User dropdown */
        .user-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px 6px 6px;
            border-radius: 99px;
            border: 1px solid #e2ebe2;
            background: #f9fdf9;
            cursor: pointer;
            transition: all .2s;
        }

        .user-pill:hover {
            background: var(--green-50);
            border-color: var(--green-200);
        }

        .user-pill .av {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--green-600);
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-pill .uname {
            font-size: .82rem;
            font-weight: 500;
            color: #1a2e1a;
        }

        /* Date badge */
        .date-badge {
            font-size: .78rem;
            color: #6b8c6b;
            padding: 4px 10px;
            border-radius: 99px;
            background: var(--green-50);
            border: 1px solid var(--green-100);
        }

        /* ─── PAGE LAYOUT ────────────────────────────────────────────── */
        .page-wrapper {
            flex: 1;
            padding: 28px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0a1f0a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .page-title .title-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--green-100);
            color: var(--green-700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        /* ─── CARDS ─────────────────────────────────────────────────── */
        .card {
            border: 1px solid #e4ede4;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #ecf5ec;
            padding: 16px 20px;
            font-weight: 600;
            font-size: .9rem;
            color: #1a2e1a;
        }

        .card-header.card-header-green {
            background: var(--green-50);
            border-bottom: 1px solid var(--green-100);
        }

        /* ─── BUTTONS ────────────────────────────────────────────────── */
        .btn-green {
            background: var(--green-600);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
            font-size: .875rem;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-green:hover {
            background: var(--green-700);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(21, 128, 61, .3);
        }

        .btn-green:active {
            transform: translateY(0);
        }

        .btn-green-outline {
            background: transparent;
            color: var(--green-700);
            border: 1px solid var(--green-300, #86efac);
            border-radius: 8px;
            padding: 7px 18px;
            font-weight: 500;
            font-size: .875rem;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-green-outline:hover {
            background: var(--green-50);
            color: var(--green-800);
            border-color: var(--green-400);
        }

        .btn-ghost {
            background: transparent;
            color: #6b8c6b;
            border: 1px solid #dce8dc;
            border-radius: 8px;
            padding: 7px 16px;
            font-weight: 500;
            font-size: .875rem;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-ghost:hover {
            background: #f4f7f4;
            color: #1a2e1a;
            border-color: #b8d4b8;
        }

        /* Override Bootstrap btn-primary */
        .btn-primary {
            background: var(--green-600);
            border-color: var(--green-600);
        }

        .btn-primary:hover {
            background: var(--green-700);
            border-color: var(--green-700);
        }

        .btn-primary:focus,
        .btn-primary:active {
            background: var(--green-800);
            border-color: var(--green-800);
        }

        /* ─── FORM CONTROLS ──────────────────────────────────────────── */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--green-500);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, .12);
        }

        .form-label {
            font-weight: 500;
            font-size: .85rem;
            color: #2d4a2d;
            margin-bottom: 5px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #d4e8d4;
            font-size: .875rem;
        }

        .input-group-text {
            background: var(--green-50);
            border-color: #d4e8d4;
            color: var(--green-700);
        }

        /* ─── TABLES ─────────────────────────────────────────────────── */
        .table>thead>tr>th {
            background: var(--green-50);
            color: #2d4a2d;
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            padding: 12px 16px;
            border-bottom: 1px solid var(--green-100);
        }

        .table>tbody>tr>td {
            padding: 13px 16px;
            vertical-align: middle;
            border-color: #f0f5f0;
            font-size: .875rem;
        }

        .table-hover>tbody>tr:hover>td {
            background: #fafdf8;
        }

        .table>tfoot>tr>td {
            padding: 12px 16px;
            font-size: .875rem;
        }

        /* ─── BADGES ─────────────────────────────────────────────────── */
        .badge {
            border-radius: 99px;
            font-weight: 500;
            font-size: .72rem;
            padding: 4px 10px;
        }

        .badge-payee {
            background: #dcfce7;
            color: #14532d;
        }

        .badge-envoyee {
            background: #dbeafe;
            color: #1e3a8a;
        }

        .badge-brouillon {
            background: #f3f4f6;
            color: #374151;
        }

        .badge-annulee {
            background: #fee2e2;
            color: #7f1d1d;
        }

        .badge-vente {
            background: var(--green-100);
            color: var(--green-800);
        }

        .badge-proforma {
            background: #dbeafe;
            color: #1e3a8a;
        }

        .badge-bordereau {
            background: #fef9c3;
            color: #713f12;
        }

        .badge-code {
            background: #f3f4f6;
            color: #374151;
            font-family: 'Courier New', monospace;
        }

        /* ─── STAT CARDS ─────────────────────────────────────────────── */
        .stat-card {
            border-radius: 14px;
            padding: 22px 24px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border: none;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(0, 0, 0, .12);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: -20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
        }

        .stat-card .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .stat-card .stat-label {
            font-size: .8rem;
            opacity: .8;
            margin-bottom: 4px;
        }

        .stat-card .stat-value {
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1;
        }

        .stat-card .stat-sub {
            font-size: .72rem;
            opacity: .7;
            margin-top: 4px;
        }

        /* Alert styles */
        .alert {
            border-radius: 10px;
            border: none;
            font-size: .875rem;
        }

        .alert-success {
            background: #dcfce7;
            color: #14532d;
        }

        .alert-danger {
            background: #fee2e2;
            color: #7f1d1d;
        }

        /* Dropdown menu */
        .dropdown-menu {
            border: 1px solid #e4ede4;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
            padding: 6px;
        }

        .dropdown-item {
            border-radius: 7px;
            padding: 8px 12px;
            font-size: .855rem;
        }

        .dropdown-item:hover {
            background: var(--green-50);
            color: var(--green-800);
        }

        .dropdown-divider {
            border-color: #e4ede4;
        }

        /* Section divider inside card */
        .section-title {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--green-700);
            margin-bottom: 12px;
        }

        /* Font-weight helpers */
        .fw-500 {
            font-weight: 500 !important;
        }

        .fw-600 {
            font-weight: 600 !important;
        }

        .fw-700 {
            font-weight: 700 !important;
        }

        .fw-800 {
            font-weight: 800 !important;
        }

        /* Pagination override */
        .page-item .page-link {
            border-radius: 7px;
            margin: 0 2px;
            border-color: #d4e8d4;
            color: var(--green-700);
        }

        .page-item.active .page-link {
            background: var(--green-600);
            border-color: var(--green-600);
        }

        .page-item .page-link:focus {
            box-shadow: 0 0 0 3px rgba(34, 197, 94, .15);
        }

        /* ─── SIDEBAR OVERLAY ──────────────────────────────────────────── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1039;
            background: rgba(0, 0, 0, .45);
            backdrop-filter: blur(2px);
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* ─── BOTTOM NAV (mobile / PWA) ─────────────────────────────────── */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background: #fff;
            border-top: 1px solid #e4ede4;
            box-shadow: 0 -2px 16px rgba(0, 0, 0, .07);
            padding-bottom: env(safe-area-inset-bottom, 0);
        }

        .bottom-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 7px 4px;
            color: #9cb49c;
            text-decoration: none;
            font-size: .6rem;
            font-weight: 500;
            transition: color .15s;
            min-height: 54px;
            position: relative;
        }

        .bottom-nav-item i {
            font-size: 1.3rem;
            margin-bottom: 2px;
            display: block;
            transition: transform .2s;
        }

        .bottom-nav-item.active {
            color: var(--green-600);
        }

        .bottom-nav-item.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 28px;
            height: 3px;
            background: var(--green-600);
            border-radius: 0 0 3px 3px;
        }

        .bottom-nav-item:hover {
            color: var(--green-600);
        }

        .bottom-nav-item:hover i {
            transform: translateY(-2px);
        }

        /* ─── TABLET & MOBILE (< 992px) ─────────────────────────────────── */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .page-wrapper {
                padding: 16px;
                padding-bottom: calc(62px + env(safe-area-inset-bottom, 8px));
            }

            .bottom-nav {
                display: flex;
            }

            .stat-card .stat-value {
                font-size: 1.35rem;
            }
        }

        /* ─── SMALL MOBILE (< 576px) ─────────────────────────────────────── */
        @media (max-width: 575px) {
            .topbar {
                padding: 0 10px;
                gap: 6px;
            }

            .topbar-breadcrumb {
                max-width: 130px;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
                font-size: .76rem;
            }

            .topbar-right {
                gap: 6px;
            }

            .page-wrapper {
                padding: 12px;
                padding-bottom: calc(62px + env(safe-area-inset-bottom, 8px));
            }

            .page-header {
                margin-bottom: 14px;
            }

            .page-title {
                font-size: 1.05rem;
            }

            .page-title .title-icon {
                width: 32px;
                height: 32px;
                font-size: .85rem;
            }

            .btn-green,
            .btn-green-outline,
            .btn-ghost {
                padding: 7px 12px;
                font-size: .82rem;
            }

            .card-header {
                padding: 12px 14px;
            }

            .table > thead > tr > th,
            .table > tbody > tr > td {
                padding: 10px 10px;
            }
        }

        /* ─── EXTRA SMALL (< 400px) ─────────────────────────────────────── */
        @media (max-width: 399px) {
            .user-pill .uname {
                display: none !important;
            }

            .topbar-breadcrumb {
                max-width: 100px;
            }
        }

        /* ─── PWA STANDALONE MODE ────────────────────────────────────────── */
        @media (display-mode: standalone) {
            .topbar {
                padding-top: env(safe-area-inset-top, 0);
                height: calc(var(--topbar-h) + env(safe-area-inset-top, 0));
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    {{-- ═══ SIDEBAR ═══ --}}
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <div class="brand-logo">F</div>
            <div>
                <div class="brand-name">FactuPro Démo</div>
                <div class="brand-sub">Gestion des Factures</div>
            </div>
        </div>

        <div class="sidebar-nav">
            <div class="nav-section-label">Principal</div>
            @can('voir-dashboard')
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
                Tableau de bord
            </a>
            @endcan
            @can('voir-factures')
            <a class="nav-link {{ request()->is('factures*') ? 'active' : '' }}" href="{{ route('factures.index') }}">
                <span class="nav-icon"><i class="bi bi-receipt"></i></span>
                Factures
            </a>
            @endcan

            <div class="nav-section-label">Catalogue</div>
            @can('voir-clients')
            <a class="nav-link {{ request()->is('clients*') ? 'active' : '' }}" href="{{ route('clients.index') }}">
                <span class="nav-icon"><i class="bi bi-people"></i></span>
                Clients
            </a>
            @endcan
            @can('voir-produits')
            <a class="nav-link {{ request()->is('produits*') ? 'active' : '' }}" href="{{ route('produits.index') }}">
                <span class="nav-icon"><i class="bi bi-box-seam"></i></span>
                Produits
            </a>
            @endcan

            @canany(['gerer-utilisateurs', 'gerer-roles', 'voir-historique'])
                <div class="nav-section-label">Administration</div>
                @can('gerer-utilisateurs')
                <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
                    Utilisateurs
                </a>
                @endcan
                @can('gerer-roles')
                <a class="nav-link {{ request()->is('roles*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                    <span class="nav-icon"><i class="bi bi-shield-lock"></i></span>
                    Rôles & Permissions
                </a>
                @endcan
                @can('voir-historique')
                <a class="nav-link {{ request()->is('historique*') ? 'active' : '' }}"
                    href="{{ route('historique.index') }}">
                    <span class="nav-icon"><i class="bi bi-clock-history"></i></span>
                    Historique
                </a>
                @endcan
                @role('admin')
                <a class="nav-link {{ request()->is('manuel*') ? 'active' : '' }}" href="{{ route('manuel.index') }}">
                    <span class="nav-icon"><i class="bi bi-book"></i></span>
                    Manuel utilisateur
                </a>
                @endrole
            @endcanany
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                <div class="flex-1 min-w-0" style="flex:1;min-width:0;">
                    <div class="user-name text-truncate">{{ Auth::user()->name ?? '' }}</div>
                    <div class="user-role">{{ Auth::user()->role ?? 'utilisateur' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                    @csrf
                    <button type="submit" class="btn btn-sm p-0" style="color:rgba(255,255,255,.4);"
                        title="Déconnexion">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <div class="main-content">

        {{-- Top Bar --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn btn-sm btn-ghost d-lg-none" id="sidebarToggle" onclick="openSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <nav class="topbar-breadcrumb">
                    <i class="bi bi-house-door" style="color: var(--green-500);"></i>
                    <span class="bc-sep">/</span>
                    <span class="bc-current">@yield('breadcrumb', 'Accueil')</span>
                </nav>
            </div>
            <div class="topbar-right">
                <span class="date-badge d-none d-sm-flex align-items-center gap-1">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->locale('fr')->isoFormat('D MMM YYYY') }}
                </span>
                {{-- Bell notification dropdown --}}
                <div class="dropdown">
                    <button class="position-relative btn btn-ghost" style="padding:7px 10px;"
                            data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                        <i class="bi bi-bell fs-5"></i>
                        @if(isset($notifCount) && $notifCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                              style="background:var(--green-600);font-size:.6rem;min-width:18px;padding:3px 5px;">
                            {{ $notifCount > 99 ? '99+' : $notifCount }}
                        </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0 shadow-lg"
                         style="width:360px;max-width:calc(100vw - 24px);border:1px solid #e4ede4;border-radius:12px;overflow:hidden;">
                        {{-- Header --}}
                        <div class="d-flex align-items-center justify-content-between px-3 py-2"
                             style="background:var(--green-50);border-bottom:1px solid var(--green-100);">
                            <span style="font-weight:600;font-size:.85rem;color:var(--green-800);">
                                <i class="bi bi-bell me-1"></i>Notifications
                                @if(isset($notifCount) && $notifCount > 0)
                                <span class="badge ms-1" style="background:var(--green-600);color:#fff;font-size:.6rem;border-radius:99px;padding:2px 7px;">
                                    {{ $notifCount }}
                                </span>
                                @endif
                            </span>
                            @if(isset($notifCount) && $notifCount > 0)
                            <form method="POST" action="{{ route('notifications.readAll') }}" class="d-inline m-0">
                                @csrf
                                <button type="submit"
                                        style="font-size:.72rem;color:var(--green-600);background:none;border:none;padding:0;cursor:pointer;text-decoration:underline;">
                                    Tout marquer lu
                                </button>
                            </form>
                            @endif
                        </div>
                        {{-- List --}}
                        <div style="max-height:340px;overflow-y:auto;">
                            @forelse(isset($recentNotifs) ? $recentNotifs : [] as $notif)
                            @php $isUnread = is_null($notif->read_at); @endphp
                            <a href="{{ route('notifications.click', $notif->id) }}"
                               class="d-flex align-items-start gap-2 px-3 py-2 text-decoration-none border-bottom"
                               style="background:{{ $isUnread ? 'var(--green-50)' : '#fff' }};transition:background .15s;"
                               onmouseover="this.style.background='#f0fdf4'"
                               onmouseout="this.style.background='{{ $isUnread ? 'var(--green-50)' : '#fff' }}'">
                                <div style="width:30px;height:30px;border-radius:8px;flex-shrink:0;margin-top:2px;
                                            display:flex;align-items:center;justify-content:center;font-size:.8rem;
                                            background:{{ $isUnread ? 'var(--green-100)' : '#f0f5f0' }};
                                            color:{{ $isUnread ? 'var(--green-700)' : '#6b8c6b' }};">
                                    <i class="bi bi-receipt"></i>
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:.8rem;color:#1a2e1a;line-height:1.35;font-weight:{{ $isUnread ? '600' : '400' }};">
                                        {{ Str::limit($notif->data['titre'] ?? 'Notification', 65) }}
                                    </div>
                                    <div style="font-size:.7rem;color:#9cad9c;margin-top:3px;">
                                        <i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                @if($isUnread)
                                <div style="width:8px;height:8px;border-radius:50%;background:var(--green-500);flex-shrink:0;margin-top:8px;"></div>
                                @endif
                            </a>
                            @empty
                            <div class="text-center py-5" style="color:#9cad9c;">
                                <i class="bi bi-bell-slash" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                                <span style="font-size:.8rem;">Aucune notification</span>
                            </div>
                            @endforelse
                        </div>
                        {{-- Footer --}}
                        <div class="text-center px-3 py-2" style="background:#fafdf9;border-top:1px solid #e8f5e9;">
                            <a href="{{ route('notifications.index') }}"
                               style="font-size:.75rem;color:var(--green-600);text-decoration:none;">
                                Voir toutes les notifications
                                @if(isset($notifCount) && $notifCount > 0)
                                · <strong>{{ $notifCount }}</strong> non lue{{ $notifCount > 1 ? 's' : '' }}
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dropdown">
                    <div class="user-pill dropdown-toggle" data-bs-toggle="dropdown"
                        style="text-decoration:none;list-style:none;">
                        <div class="av">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                        <span class="uname d-none d-sm-inline">{{ Auth::user()->name ?? '' }}</span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end mt-2">
                        <li class="px-3 py-2">
                            <div style="font-size:.8rem;font-weight:600;color:#1a2e1a;">{{ Auth::user()->name ?? '' }}
                            </div>
                            <div style="font-size:.72rem;color:#6b8c6b;">{{ Auth::user()->email ?? '' }}</div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                                    class="bi bi-person-gear me-2" style="color:var(--green-600);"></i>Mon profil</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="px-4 pt-3">
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2"
                    role="alert">
                    <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="px-4 pt-3">
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2"
                    role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if ($errors->any())
            <div class="px-4 pt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                    </div>
                    <ul class="mb-0 ps-4 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        {{-- Page Content --}}
        <main class="page-wrapper">
            @yield('content')
        </main>
    </div>

    {{-- ─── BOTTOM NAV (mobile / PWA) ───────────────────────────────────── --}}
    <nav class="bottom-nav" aria-label="Navigation mobile">
        @can('voir-dashboard')
        <a class="bottom-nav-item {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi {{ request()->is('dashboard') ? 'bi-speedometer2' : 'bi-speedometer2' }}"></i>
            Dashboard
        </a>
        @endcan
        @can('voir-factures')
        <a class="bottom-nav-item {{ request()->is('factures*') ? 'active' : '' }}" href="{{ route('factures.index') }}">
            <i class="bi bi-receipt"></i>
            Factures
        </a>
        @endcan
        @can('voir-clients')
        <a class="bottom-nav-item {{ request()->is('clients*') ? 'active' : '' }}" href="{{ route('clients.index') }}">
            <i class="bi bi-people"></i>
            Clients
        </a>
        @endcan
        @can('voir-produits')
        <a class="bottom-nav-item {{ request()->is('produits*') ? 'active' : '' }}" href="{{ route('produits.index') }}">
            <i class="bi bi-box-seam"></i>
            Produits
        </a>
        @endcan
        @can('gerer-utilisateurs')
        <a class="bottom-nav-item {{ request()->is('users*') || request()->is('roles*') || request()->is('historique*') ? 'active' : '' }}"
           href="{{ route('users.index') }}">
            <i class="bi bi-shield-lock"></i>
            Admin
        </a>
        @endcan
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Auto-dismiss alerts after 5s
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                try {
                    new bootstrap.Alert(el).close();
                } catch (e) {}
            });
        }, 5000);

        // Flash SweetAlert
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: @json(session('success')),
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: @json(session('error')),
                confirmButtonColor: '#16a34a'
            });
        @endif

        // Confirmation de suppression via SweetAlert
        function confirmDelete(formId, message) {
            message = message || 'Cette action est irréversible.';
            Swal.fire({
                title: 'Confirmer la suppression',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="bi bi-trash"></i> Supprimer',
                cancelButtonText: 'Annuler',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        // Confirmation générique
        function confirmAction(formId, title, message, confirmText, icon) {
            Swal.fire({
                title: title || 'Confirmer',
                text: message || '',
                icon: icon || 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#6b7280',
                confirmButtonText: confirmText || 'Confirmer',
                cancelButtonText: 'Annuler',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        function openSidebar() {
            document.getElementById('sidebar').classList.add('show');
            document.getElementById('sidebarOverlay').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('show');
            document.getElementById('sidebarOverlay').classList.remove('show');
            document.body.style.overflow = '';
        }

        // Close sidebar automatically when a nav link is tapped on mobile
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) closeSidebar();
            });
        });

        // PWA: register service worker
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        // PWA: capture install prompt for later use
        window.addEventListener('beforeinstallprompt', e => {
            e.preventDefault();
            window._pwaInstallPrompt = e;
        });
    </script>
    @stack('scripts')
</body>

</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin PO Haryanto')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            /* Referensi: skala warna Tailwind (blue + slate) untuk dashboard yang lebih natural */
            --brand: #1D4ED8;     /* blue-700 */
            --brand-2: #2563EB;   /* blue-600 */
            --accent: #60A5FA;    /* blue-400 */
            --tint: #EFF6FF;      /* blue-50 */
            --tint-2: #DBEAFE;    /* blue-100 */
            --accent-2: #b4232c;

            --ink: #0f172a;       /* slate-900 */
            --muted: #64748b;     /* slate-500 */
            --bg: #ffffff;
            --card: rgba(255, 255, 255, 1);
            --border: #e2e8f0;    /* slate-200 */
            --shadow: 0 18px 60px rgba(15, 23, 42, 0.08);
            --radius: 1.25rem;

            /* Alias agar halaman admin yang lama tetap cocok */
            --primary: var(--brand);
            --primary-dark: var(--brand-2);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: var(--tint);
            --sidebar-width: 260px;

            /* Override utilitas Bootstrap (admin-only) */
            --bs-primary: var(--brand-2);
            --bs-primary-rgb: 37, 99, 235;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--tint);
            color: var(--ink);
            min-height: 100vh;
            line-height: 1.55;
        }

        /* Subtle background accents */
        body::before {
            content: '';
            position: fixed;
            inset: -120px -140px auto auto;
            width: 520px;
            height: 520px;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.10);
            filter: blur(26px);
            z-index: -1;
        }

        body::after {
            content: '';
            position: fixed;
            inset: auto auto -200px -160px;
            width: 620px;
            height: 620px;
            border-radius: 999px;
            background: rgba(96, 165, 250, 0.14);
            filter: blur(28px);
            z-index: -1;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            box-shadow: 4px 0 30px rgba(29, 78, 216, 0.18);
            z-index: 1000;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .sidebar .navbar-brand {
            font-size: 1.25rem;
            font-weight: 800;
            color: white !important;
            text-decoration: none;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.16);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
            font-size: 1.2rem;
        }

        .sidebar .brand-text {
            line-height: 1.1;
        }

        .sidebar-label {
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 800;
            margin: -0.5rem 0 1rem;
        }

        .sidebar .nav {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            padding: 0.75rem 0.95rem;
            border-radius: 0.85rem;
            margin-bottom: 0;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border: 1px solid transparent;
        }

        .sidebar .nav-link i {
            width: 1.3rem;
            text-align: center;
            font-size: 1.05rem;
        }

        .sidebar .nav-link .nav-text {
            flex: 1;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white !important;
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.22);
            transform: translateX(0);
        }

        .sidebar .nav-link.active {
            box-shadow: inset 3px 0 0 rgba(255, 255, 255, 0.85);
        }

        .sidebar .logout-wrapper {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Main Content Adjustment */
        .admin-container {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            width: calc(100% - var(--sidebar-width));
            transition: all 0.3s ease;
        }

        /* Hero header (per-page) */
        .admin-hero {
            position: relative;
            overflow: hidden;
            border-radius: calc(var(--radius) + 0.25rem);
            background: linear-gradient(135deg, var(--brand), var(--brand-2) 55%, var(--accent));
            color: #fff;
            box-shadow: 0 26px 70px rgba(15, 23, 42, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .admin-hero::before {
            content: '';
            position: absolute;
            inset: -120px -160px auto auto;
            width: 420px;
            height: 420px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            filter: blur(22px);
        }

        .admin-hero::after {
            content: '';
            position: absolute;
            inset: auto auto -180px -120px;
            width: 520px;
            height: 520px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            filter: blur(26px);
        }

        .admin-hero > * { position: relative; z-index: 1; }

        .admin-hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            font-weight: 800;
            font-size: 0.8rem;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.24);
        }

        .admin-hero-title {
            font-weight: 900;
            letter-spacing: -0.03em;
            line-height: 1.12;
            margin: 0.35rem 0 0.25rem;
        }

        .admin-hero-sub {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 700;
            margin: 0;
        }

        /* Page headings */
        .page-title {
            font-weight: 900;
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
        }

        .page-subtitle {
            color: var(--muted);
            font-weight: 700;
        }

        /* Surfaces */
        .admin-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        /* Table cards: fix rounded-corner bleed + make tables feel friendly */
        .admin-card.p-0 {
            overflow: hidden;
        }

        .admin-card.p-0 > .table-responsive {
            border-radius: inherit;
            background: var(--card);
        }

        /* Cards & Components */
        .card {
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            border-radius: var(--radius);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 26px 80px rgba(29, 78, 216, 0.12);
            transform: translateY(-4px);
        }

        .table thead th {
            background: rgba(37, 99, 235, 0.08);
            color: rgba(15, 23, 42, 0.72);
            font-weight: 800;
            text-transform: none;
            letter-spacing: 0.01em;
            font-size: 0.82rem;
            border-bottom-color: rgba(148, 163, 184, 0.38);
        }

        /* Tables (lebih halus, nyatu biru+putih, teks lebih nyaman) */
        .table {
            --bs-table-color: var(--ink);
            --bs-table-bg: transparent;
            --bs-table-border-color: rgba(148, 163, 184, 0.28);
            --bs-table-striped-bg: rgba(37, 99, 235, 0.03);
            --bs-table-striped-color: var(--ink);
            --bs-table-hover-bg: rgba(37, 99, 235, 0.055);
            --bs-table-hover-color: var(--ink);
            margin-bottom: 0;
            font-size: 0.92rem;
            line-height: 1.35;
        }

        .table > :not(caption) > * > * {
            padding: 0.95rem 1rem;
            border-bottom-color: rgba(148, 163, 184, 0.26);
        }

        .table tbody td {
            color: rgba(15, 23, 42, 0.88);
            font-weight: 650;
        }

        .table tbody tr {
            transition: background-color 0.15s ease;
        }

        .table tbody tr:last-child > * {
            border-bottom-width: 0;
        }

        .table .text-muted,
        .table .text-muted.small,
        .table small.text-muted {
            color: rgba(100, 116, 139, 0.92) !important;
        }

        .table td.text-end,
        .table th.text-end {
            white-space: nowrap;
        }

        /* Buttons */
        .btn {
            border-radius: 1rem;
            font-weight: 800;
            padding: 0.7rem 1rem;
        }

        .btn-brand,
        .btn-primary {
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            border: none;
            color: #fff;
            box-shadow: 0 14px 34px rgba(37, 99, 235, 0.22);
        }

        .btn-dark {
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            border: none;
            color: #fff;
            box-shadow: 0 14px 34px rgba(37, 99, 235, 0.22);
        }

        .btn-brand:hover,
        .btn-primary:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 18px 44px rgba(37, 99, 235, 0.26);
        }

        .btn-dark:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 18px 44px rgba(37, 99, 235, 0.26);
        }

        .btn-ghost,
        .btn-light {
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid var(--border);
            color: var(--ink);
        }

        .btn-ghost:hover,
        .btn-light:hover {
            background: rgba(255, 255, 255, 0.96);
            color: var(--ink);
        }

        .btn-outline-primary {
            border-color: rgba(37, 99, 235, 0.40);
            color: var(--brand-2);
        }

        .btn-outline-primary:hover {
            background: rgba(37, 99, 235, 0.10);
            border-color: rgba(37, 99, 235, 0.52);
            color: var(--brand-2);
        }

        /* Forms */
        .form-control, .form-select {
            border-radius: 1rem;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.90);
            padding: 0.85rem 1rem;
            font-weight: 700;
        }

        .admin-filter {
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.35);
            border-radius: calc(var(--radius) - 0.35rem);
            padding: 1.25rem;
        }

        .admin-filter .form-label {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 800;
        }

        .admin-filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
        }

        .form-control:focus, .form-select:focus {
            border-color: rgba(37, 99, 235, 0.52);
            box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.14);
        }

        /* Badges */
        .badge {
            font-weight: 700;
            padding: 0.5rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-primary {
            background: rgba(37, 99, 235, 0.14) !important;
            color: var(--brand-2) !important;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.15) !important;
            color: #059669 !important;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.15) !important;
            color: #d97706 !important;
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.15) !important;
            color: #dc2626 !important;
        }

        .btn-logout {
            width: 100%;
            text-align: left;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .admin-container {
                margin-left: 0;
                width: 100%;
            }
            /* Tombol mobile menu jika dibutuhkan */
            .mobile-toggle {
                display: block;
                position: fixed;
                top: 1rem;
                right: 1rem;
                z-index: 1001;
            }
        }

        /* Print */
        @media print {
            body {
                background: #fff !important;
            }

            .sidebar,
            .no-print {
                display: none !important;
            }

            .admin-container {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 0 !important;
            }

            .admin-card,
            .card {
                box-shadow: none !important;
            }

            .admin-card {
                border-color: rgba(148, 163, 184, 0.35) !important;
            }

            a[href]:after {
                content: "";
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
        <span class="brand-icon"><i class="bi bi-grid-1x2"></i></span>
        <span class="brand-text">Panel Admin</span>
    </a>

    <div class="sidebar-label">Menu Utama</div>

    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-grid-1x2"></i>
            <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.buses.*') ? 'active' : '' }}" href="{{ route('admin.buses.index') }}">
            <i class="bi bi-bus-front"></i>
            <span class="nav-text">Armada</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.routes.*') ? 'active' : '' }}" href="{{ route('admin.routes.index') }}">
            <i class="bi bi-signpost-2"></i>
            <span class="nav-text">Rute</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}" href="{{ route('admin.schedules.index') }}">
            <i class="bi bi-calendar-week"></i>
            <span class="nav-text">Jadwal</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
            <i class="bi bi-journal-text"></i>
            <span class="nav-text">Booking</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">
            <i class="bi bi-receipt"></i>
            <span class="nav-text">Transaksi</span>
        </a>
    </nav>

    <div class="logout-wrapper">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-logout">
                <i class="bi bi-box-arrow-right me-2"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<main class="admin-container">
    @if (session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
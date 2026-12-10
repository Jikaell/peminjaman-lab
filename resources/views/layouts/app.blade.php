<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Peminjaman Lab') — Peminjaman Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 260px;
            --accent: #6366f1;
            --accent-light: #eef2ff;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
        }

        body {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--body-bg);
            color: var(--text-primary);
            font-size: 15px;
            line-height: 1.5;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand .brand-icon {
            width: 38px; height: 38px;
            background: var(--accent);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.15rem;
        }

        .sidebar-brand .brand-name {
            color: #fff; font-weight: 700; font-size: 1rem; letter-spacing: -0.01em;
        }
        .sidebar-brand .brand-sub {
            color: #94a3b8; font-size: 0.72rem; font-weight: 500;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-nav .nav-label {
            color: #64748b;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.75rem 0.75rem 0.35rem;
        }

        .sidebar-nav .nav-item a {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 0.75rem;
            border-radius: 8px;
            color: #cbd5e1;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .sidebar-nav .nav-item a:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .sidebar-nav .nav-item a.active {
            background: var(--accent);
            color: #fff;
        }

        .sidebar-nav .nav-item a i {
            font-size: 1.05rem;
            width: 1.2rem;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .sidebar-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--accent);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 0.85rem;
        }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }
        .sidebar-user-name {
            color: #fff;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-role-badge {
            color: #94a3b8;
            font-size: 0.72rem;
            text-transform: capitalize;
        }

        .sidebar-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.55rem;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px;
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }
        .sidebar-logout:hover {
            background: rgba(255,255,255,0.06);
            color: #fff;
            border-color: rgba(255,255,255,0.2);
        }

        /* ===== Main content ===== */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            padding: 2rem 2.25rem;
        }

        /* ===== Page header ===== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin: 0;
        }
        .page-subtitle {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        /* ===== Card ===== */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .card-body {
            padding: 1.25rem;
        }

        /* ===== Stat cards ===== */
        .stat-card {
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--card-bg);
            padding: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s;
        }
        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .stat-icon.blue { background: #eff6ff; color: #3b82f6; }
        .stat-icon.amber { background: #fffbeb; color: #f59e0b; }
        .stat-icon.green { background: #f0fdf4; color: #22c55e; }
        .stat-icon.red { background: #fef2f2; color: #ef4444; }
        .stat-icon.purple { background: #f5f3ff; color: #8b5cf6; }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1;
        }
        .stat-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
            margin-top: 0.25rem;
        }

        /* ===== Status badges ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.65rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .status-badge .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .status-badge.pending { background: #fffbeb; color: #b45309; }
        .status-badge.pending .dot { background: #f59e0b; }
        .status-badge.disetujui { background: #f0fdf4; color: #15803d; }
        .status-badge.disetujui .dot { background: #22c55e; }
        .status-badge.dipinjam { background: #eff6ff; color: #1d4ed8; }
        .status-badge.dipinjam .dot { background: #3b82f6; }
        .status-badge.terlambat { background: #fef2f2; color: #b91c1c; }
        .status-badge.terlambat .dot { background: #ef4444; }
        .status-badge.selesai { background: #f1f5f9; color: #475569; }
        .status-badge.selesai .dot { background: #94a3b8; }
        .status-badge.ditolak { background: #fef2f2; color: #991b1b; }
        .status-badge.ditolak .dot { background: #dc2626; }
        .status-badge.dibatalkan { background: #f1f5f9; color: #64748b; }
        .status-badge.dibatalkan .dot { background: #94a3b8; }

        /* ===== Tables ===== */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .data-table thead th {
            background: #f8fafc;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .data-table thead th:first-child { border-top-left-radius: 8px; }
        .data-table thead th:last-child { border-top-right-radius: 8px; }
        .data-table tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.875rem;
            vertical-align: middle;
        }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: #f8fafc; }
        .data-table tbody tr:last-child td:first-child { border-bottom-left-radius: 8px; }
        .data-table tbody tr:last-child td:last-child { border-bottom-right-radius: 8px; }

        /* ===== Action buttons ===== */
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.4rem 0.75rem;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }
        .action-btn:hover {
            background: var(--accent-light);
            border-color: var(--accent);
            color: var(--accent);
        }
        .action-btn.danger:hover {
            background: #fef2f2;
            border-color: #ef4444;
            color: #dc2626;
        }
        .action-btn.success:hover {
            background: #f0fdf4;
            border-color: #22c55e;
            color: #15803d;
        }

        /* ===== Forms ===== */
        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.35rem;
        }
        .form-control, .form-select {
            border: 1px solid var(--border);
            font-size: 0.875rem;
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }
        .form-control:disabled, .form-select:disabled {
            background: #f1f5f9;
            color: #94a3b8;
        }
        .input-group .form-control, .input-group .form-select {
            flex: 1;
        }

        .form-section {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            margin-bottom: 1.5rem;
        }
        .form-section-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .form-section-body {
            padding: 1.25rem;
        }

        /* ===== Alerts ===== */
        .alert {
            border-radius: 10px;
            padding: 0.9rem 1.15rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .alert .alert-icon { font-size: 1.1rem; flex-shrink: 0; }

        /* ===== Empty state ===== */
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
        }
        .empty-state-icon {
            width: 56px; height: 56px;
            margin: 0 auto 1rem;
            background: var(--accent-light);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--accent);
            font-size: 1.5rem;
        }
        .empty-state-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.35rem;
        }
        .empty-state-desc {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        /* ===== Filter pills ===== */
        .filter-pills {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
        }
        .filter-pill {
            padding: 0.4rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text-secondary);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .filter-pill:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-light);
        }
        .filter-pill.active {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }
        .filter-pill .count {
            background: rgba(0,0,0,0.08);
            padding: 0.1rem 0.45rem;
            border-radius: 10px;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .filter-pill.active .count {
            background: rgba(255,255,255,0.25);
        }

        /* ===== Detail list ===== */
        .detail-list {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 0;
        }
        .detail-list dt {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            padding: 0.7rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .detail-list dd {
            font-size: 0.875rem;
            padding: 0.7rem 1.25rem;
            border-bottom: 1px solid var(--border);
            margin: 0;
        }
        .detail-list > :nth-last-child(2),
        .detail-list > :last-child {
            border-bottom: none;
        }

        /* ===== Code / mono ===== */
        .code {
            font-family: "JetBrains Mono", "Fira Code", monospace;
            font-size: 0.78rem;
            background: #f1f5f9;
            padding: 0.2rem 0.5rem;
            border-radius: 5px;
            color: #475569;
        }

        /* ===== Mobile ===== */
        @media (max-width: 991.98px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 1.25rem; }
            .sidebar-mobile {
                display: block !important;
            }
        }

        /* ===== Pagination ===== */
        .pagination {
            display: flex;
            gap: 0.35rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .pagination li a,
        .pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 0.6rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            text-decoration: none;
            color: var(--text-secondary);
            background: #fff;
            border: 1px solid var(--border);
            transition: all 0.15s;
        }
        .pagination li a:hover {
            background: var(--accent-light);
            border-color: var(--accent);
            color: var(--accent);
        }
        .pagination li.active a,
        .pagination li.active span {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .pagination .disabled a,
        .pagination .disabled span {
            opacity: 0.4;
            pointer-events: none;
        }
        .pagination .page-item + .page-item {
            margin-left: 0;
        }
        .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 0.6rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-secondary);
            background: #fff;
            border: 1px solid var(--border);
            text-decoration: none;
            transition: all 0.15s;
        }
        .pagination .page-item.active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .pagination .page-item.disabled .page-link {
            opacity: 0.4;
        }
        .pagination .page-item.active .page-link,
        .pagination .page-item .page-link:hover {
            background: var(--accent-light);
            border-color: var(--accent);
            color: var(--accent);
        }
        .pagination .page-item.active .page-link {
            background: var(--accent);
            color: #fff;
        }

        .sidebar-mobile {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0;
            background: var(--sidebar-bg);
            z-index: 100;
            padding: 0.75rem 1rem;
        }
        .sidebar-mobile .mobile-nav {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
        }
        .sidebar-mobile .mobile-nav a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            white-space: nowrap;
        }
        .sidebar-mobile .mobile-nav a:hover,
        .sidebar-mobile .mobile-nav a.active {
            background: var(--accent);
            color: #fff;
        }
        @media (min-width: 992px) {
            .main-content { padding-top: 2rem; }
        }
    </style>
</head>
<body>

<!-- Mobile top bar -->
<nav class="sidebar-mobile">
    <div class="mobile-nav">
        <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ url('/katalog') }}" class="{{ request()->is('katalog') ? 'active' : '' }}">Katalog</a>
        <a href="{{ url('/peminjaman') }}" class="{{ request()->is('peminjaman*') ? 'active' : '' }}">Peminjaman</a>
        @if(auth()->user()->isAdmin())
        <a href="{{ url('/users') }}" class="{{ request()->is('users') ? 'active' : '' }}">Pengguna</a>
        @endif
    </div>
</nav>

<!-- Desktop sidebar -->
<aside class="sidebar d-none d-lg-flex flex-column">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-flask"></i></div>
        <div>
            <div class="brand-name">Peminjaman Lab</div>
            <div class="brand-sub">Sistem Informasi</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <div class="nav-item">
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ url('/katalog') }}" class="{{ request()->is('katalog') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Katalog Alat
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ url('/peminjaman') }}" class="{{ request()->is('peminjaman*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Peminjaman
            </a>
        </div>

        @if(auth()->user()->isAdmin())
        <div class="nav-label mt-3">Manajemen</div>
        <div class="nav-item">
            <a href="{{ url('/users') }}" class="{{ request()->is('users') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Pengguna
            </a>
        </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-role-badge">{{ auth()->user()->role }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-logout">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<!-- Main -->
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible mb-4" role="alert">
            <i class="bi bi-check-circle-fill alert-icon"></i>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
            <i class="bi bi-x-circle-fill alert-icon"></i>
            <div class="flex-grow-1">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill alert-icon"></i>
            <div class="flex-grow-1">
                <ul class="mb-0 ms-2" style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li class="mb-1">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

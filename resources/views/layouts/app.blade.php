<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Peminjaman Lab')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 272px;
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --accent-light: #eef2ff;
            --accent-subtle: #e0e7ff;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-text-active: #fff;
            --sidebar-hover: #1e293b;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --radius: 12px;
            --radius-sm: 8px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.12);
        }

        * { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }

        body {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--body-bg);
            color: var(--text-primary);
            font-size: 14px;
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
            padding: 1.5rem 1.25rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--accent) 0%, #7c3aed 100%);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.1rem;
            flex-shrink: 0;
        }

        .brand-name {
            color: #fff; font-weight: 700; font-size: 0.95rem;
            letter-spacing: -0.01em; line-height: 1.2;
        }
        .brand-sub {
            color: #64748b; font-size: 0.7rem; font-weight: 500;
            text-transform: uppercase; letter-spacing: 0.05em;
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 2px;
            overflow-y: auto;
        }

        .nav-label {
            color: #475569;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 1rem 0.75rem 0.5rem;
        }
        .sidebar-nav .nav-label:first-child { padding-top: 0; }

        .sidebar-nav .nav-item a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 0.75rem;
            border-radius: var(--radius-sm);
            color: var(--sidebar-text);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sidebar-nav .nav-item a:hover {
            background: var(--sidebar-hover);
            color: #e2e8f0;
        }

        .sidebar-nav .nav-item a.active {
            background: linear-gradient(135deg, var(--accent) 0%, #7c3aed 100%);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }

        .sidebar-nav .nav-item a i {
            font-size: 1rem;
            width: 1.25rem;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            padding: 0.75rem;
            background: rgba(255,255,255,0.04);
            border-radius: var(--radius-sm);
        }

        .sidebar-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent) 0%, #7c3aed 100%);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 0.85rem;
            flex-shrink: 0;
        }

        .sidebar-user-name {
            color: #e2e8f0;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }
        .sidebar-role-badge {
            color: #64748b;
            font-size: 0.72rem;
            text-transform: capitalize;
            line-height: 1.3;
        }

        .sidebar-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-sm);
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
            font-family: inherit;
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
            padding: 2rem 2.5rem;
            max-width: calc(100% - var(--sidebar-w));
        }

        .content-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ===== Page header ===== */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-title {
            font-size: 1.625rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            margin: 0;
            line-height: 1.2;
        }
        .page-subtitle {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 0.375rem;
            max-width: 400px;
        }

        /* ===== Card ===== */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .card-body {
            padding: 1.25rem;
        }

        /* ===== Buttons ===== */
        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.625rem 1.25rem;
            transition: all 0.15s;
            box-shadow: 0 1px 2px rgba(79,70,229,0.25);
        }
        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
            transform: translateY(-1px);
        }
        .btn-primary:active { transform: translateY(0); }

        .btn-outline-secondary {
            border-radius: var(--radius-sm);
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.625rem 1.25rem;
            color: var(--text-secondary);
            border-color: var(--border);
        }
        .btn-outline-secondary:hover {
            background: var(--body-bg);
            color: var(--text-primary);
            border-color: var(--border);
        }

        .btn-success {
            border-radius: var(--radius-sm);
            font-weight: 600;
        }
        .btn-danger {
            border-radius: var(--radius-sm);
            font-weight: 600;
        }
        .btn-warning {
            border-radius: var(--radius-sm);
            font-weight: 600;
        }

        /* ===== Stat cards ===== */
        .stat-card {
            border-radius: var(--radius);
            border: 1px solid var(--border);
            background: var(--card-bg);
            padding: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            box-shadow: var(--shadow-sm);
            transition: all 0.2s;
            height: 100%;
        }
        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
            border-color: var(--accent-subtle);
        }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-icon.blue { background: #eff6ff; color: #3b82f6; }
        .stat-icon.amber { background: #fffbeb; color: #f59e0b; }
        .stat-icon.green { background: #f0fdf4; color: #22c55e; }
        .stat-icon.red { background: #fef2f2; color: #ef4444; }
        .stat-icon.purple { background: #f5f3ff; color: #8b5cf6; }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1;
        }
        .stat-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
            margin-top: 0.375rem;
        }

        /* ===== Status badges ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }
        .status-badge .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
            box-shadow: 0 0 6px currentColor;
        }
        .status-badge.pending { background: #fffbeb; color: #92400e; }
        .status-badge.pending .dot { background: #f59e0b; }
        .status-badge.disetujui { background: #f0fdf4; color: #166534; }
        .status-badge.disetujui .dot { background: #22c55e; }
        .status-badge.dipinjam { background: #eff6ff; color: #1e40af; }
        .status-badge.dipinjam .dot { background: #3b82f6; }
        .status-badge.terlambat { background: #fef2f2; color: #991b1b; }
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
            background: #fafbfc;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .data-table thead th:first-child { border-top-left-radius: var(--radius-sm); }
        .data-table thead th:last-child { border-top-right-radius: var(--radius-sm); }
        .data-table tbody td {
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.875rem;
            vertical-align: middle;
        }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr { transition: background 0.1s; }
        .data-table tbody tr:hover td { background: #fafbfc; }

        /* ===== Action buttons ===== */
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.4rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            font-family: inherit;
        }
        .action-btn:hover {
            background: var(--accent-light);
            border-color: var(--accent);
            color: var(--accent);
            box-shadow: 0 2px 4px rgba(79,70,229,0.1);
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
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.375rem;
        }
        .form-control, .form-select {
            border: 1.5px solid var(--border);
            font-size: 0.875rem;
            padding: 0.625rem 0.875rem;
            border-radius: var(--radius-sm);
            transition: border-color 0.15s, box-shadow 0.15s;
            background: #fff;
            color: var(--text-primary);
        }
        .form-control::placeholder { color: #94a3b8; }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
            outline: none;
        }
        .form-control:disabled, .form-select:disabled {
            background: #f1f5f9;
            color: #94a3b8;
        }

        .form-section {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        .form-section-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #fafbfc;
        }
        .form-section-body {
            padding: 1.5rem;
        }

        /* ===== Alerts ===== */
        .alert {
            border-radius: var(--radius-sm);
            padding: 1rem 1.25rem;
            font-size: 0.875rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            border: 1px solid transparent;
        }
        .alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }
        .alert-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }
        .alert .alert-icon { font-size: 1.1rem; flex-shrink: 0; margin-top: 1px; }
        .alert .btn-close { margin-right: -0.25rem; }

        /* ===== Empty state ===== */
        .empty-state {
            text-align: center;
            padding: 3.5rem 1.5rem;
        }
        .empty-state-icon {
            width: 64px; height: 64px;
            margin: 0 auto 1.25rem;
            background: var(--accent-light);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--accent);
            font-size: 1.5rem;
        }
        .empty-state-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.375rem;
            color: var(--text-primary);
        }
        .empty-state-desc {
            color: var(--text-secondary);
            font-size: 0.875rem;
            max-width: 320px;
            margin: 0 auto;
        }

        /* ===== Filter pills ===== */
        .filter-pills {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .filter-pill {
            padding: 0.5rem 1rem;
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
            gap: 0.4rem;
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
            box-shadow: 0 2px 8px rgba(79,70,229,0.25);
        }
        .filter-pill .pill-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }
        .filter-pill.active .pill-dot {
            background: rgba(255,255,255,0.8);
        }

        /* ===== Detail list ===== */
        .detail-list {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 0;
        }
        .detail-list dt {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid var(--border-light);
        }
        .detail-list dd {
            font-size: 0.875rem;
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid var(--border-light);
            margin: 0;
        }
        .detail-list > :nth-last-child(2),
        .detail-list > :last-child {
            border-bottom: none;
        }

        /* ===== Code / mono ===== */
        .code {
            font-family: "JetBrains Mono", "Fira Code", "SF Mono", monospace;
            font-size: 0.78rem;
            background: #f1f5f9;
            padding: 0.2rem 0.5rem;
            border-radius: 5px;
            color: #475569;
            font-weight: 500;
        }

        /* ===== Avatar chip ===== */
        .avatar-chip {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--accent-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .avatar-chip.sm {
            width: 26px; height: 26px;
            font-size: 0.7rem;
        }

        /* ===== Timeline ===== */
        .timeline {
            position: relative;
            padding-left: 1.25rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 14px;
            top: 12px;
            bottom: 12px;
            width: 2px;
            background: var(--border);
        }
        .timeline-item {
            position: relative;
            padding: 0.75rem 0;
            padding-left: 1rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -1.25rem;
            top: 0.95rem;
            width: 12px; height: 12px;
            border-radius: 50%;
            background: var(--accent);
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px var(--accent-light);
        }
        .timeline-item:first-child::before {
            background: var(--accent);
            box-shadow: 0 0 0 2px var(--accent);
        }

        /* ===== Timeline status icon ===== */
        .tl-icon {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--accent-light);
            color: var(--accent);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem;
            flex-shrink: 0;
            position: absolute;
            left: -1.25rem;
            top: 0.65rem;
            z-index: 1;
        }

        /* ===== Pagination ===== */
        .pagination {
            display: flex;
            gap: 0.35rem;
            list-style: none;
            padding: 0;
            margin: 1.5rem 0 0;
            justify-content: center;
        }
        .pagination li a,
        .pagination li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 0.75rem;
            border-radius: var(--radius-sm);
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
            box-shadow: 0 2px 6px rgba(79,70,229,0.25);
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
            min-width: 38px;
            height: 38px;
            padding: 0 0.75rem;
            border-radius: var(--radius-sm);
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
            box-shadow: 0 2px 6px rgba(79,70,229,0.25);
        }
        .pagination .page-item.disabled .page-link {
            opacity: 0.4;
        }
        .pagination .page-item .page-link:hover {
            background: var(--accent-light);
            border-color: var(--accent);
            color: var(--accent);
        }
        .pagination .page-item.active .page-link {
            background: var(--accent);
            color: #fff;
        }

        /* ===== Mobile ===== */
        @media (max-width: 991.98px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 1.25rem; max-width: 100%; }
            .sidebar-mobile { display: block !important; }
            .content-inner { max-width: 100%; }
        }

        .sidebar-mobile {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0;
            background: var(--sidebar-bg);
            z-index: 100;
            padding: 0.75rem 1rem;
            box-shadow: var(--shadow-lg);
        }
        .sidebar-mobile .mobile-nav {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
        }
        .sidebar-mobile .mobile-nav a {
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            white-space: nowrap;
            transition: all 0.15s;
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
        <div class="nav-label">Manajemen</div>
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
    <div class="content-inner">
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

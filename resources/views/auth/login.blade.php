<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Peminjaman Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --accent: #6366f1;
            --accent-dark: #4f46e5;
            --sidebar-bg: #1e293b;
            --body-bg: #f8fafc;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--body-bg);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 960px;
            width: 100%;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12);
        }

        /* Left panel */
        .login-left {
            background: var(--sidebar-bg);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .login-left::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            background: var(--accent);
            opacity: 0.15;
            border-radius: 50%;
        }
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -40px; left: -40px;
            width: 160px; height: 160px;
            background: var(--accent);
            opacity: 0.08;
            border-radius: 50%;
        }
        .login-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2.5rem;
        }
        .login-brand-icon {
            width: 44px; height: 44px;
            background: var(--accent);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 1.3rem;
        }
        .login-brand-name {
            color: #fff;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
        .login-brand-sub {
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .login-tagline {
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }
        .login-features {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .login-feature {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .login-feature-icon {
            width: 36px; height: 36px;
            background: rgba(99,102,241,0.2);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            color: #818cf8;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .login-feature-text {
            color: #cbd5e1;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Right panel */
        .login-right {
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.35rem;
        }
        .login-desc {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.35rem;
        }
        .form-control {
            border: 1px solid var(--border);
            font-size: 0.9rem;
            padding: 0.65rem 0.85rem;
            border-radius: 8px;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }

        .login-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.25rem;
        }

        .login-btn {
            width: 100%;
            padding: 0.75rem;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .login-btn:hover { background: var(--accent-dark); }

        .login-demo {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
        }
        .login-demo-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
        }
        .login-demo-list {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .login-demo-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.82rem;
            color: var(--text-secondary);
        }
        .login-demo-item i { color: var(--accent); font-size: 0.9rem; }
        .login-demo-item .code {
            font-family: "JetBrains Mono", monospace;
            background: #f1f5f9;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            font-size: 0.78rem;
            color: #475569;
        }

        @media (max-width: 767.98px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 420px;
            }
            .login-left { display: none; }
            .login-right { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <!-- Left: Brand -->
    <div class="login-left">
        <div class="login-brand">
            <div class="login-brand-icon"><i class="bi bi-flask"></i></div>
            <div>
                <div class="login-brand-name">Peminjaman Lab</div>
                <div class="login-brand-sub">Sistem Informasi</div>
            </div>
        </div>

        <p class="login-tagline">
            Kelola peminjaman alat praktikum dan ruang lab kampus
            dalam satu platform yang rapi dan terukur.
        </p>

        <div class="login-features">
            <div class="login-feature">
                <div class="login-feature-icon"><i class="bi bi-check2-circle"></i></div>
                <div class="login-feature-text">Alur persetujuan &amp; serah terima</div>
            </div>
            <div class="login-feature">
                <div class="login-feature-icon"><i class="bi bi-box-seam"></i></div>
                <div class="login-feature-text">Pantauan stok real-time</div>
            </div>
            <div class="login-feature">
                <div class="login-feature-icon"><i class="bi bi-clock"></i></div>
                <div class="login-feature-text">Deteksi keterlambatan otomatis</div>
            </div>
            <div class="login-feature">
                <div class="login-feature-icon"><i class="bi bi-shield-check"></i></div>
                <div class="login-feature-text">Hak akses 3 peran (Peminjam, Laboran, Admin)</div>
            </div>
        </div>
    </div>

    <!-- Right: Form -->
    <div class="login-right">
        <h1 class="login-title">Selamat datang</h1>
        <p class="login-desc">Masuk ke akun Anda untuk melanjutkan.</p>

        @if($errors->any())
            <div class="login-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email') }}" required autofocus
                       placeholder="nama@lab.test">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control"
                       required placeholder="••••••••">
            </div>
            <div class="mb-4 form-check" style="font-size: 0.85rem;">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label for="remember" class="form-check-label" style="color: var(--text-secondary);">Ingat saya</label>
            </div>
            <button type="submit" class="login-btn">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <div class="login-demo">
            <div class="login-demo-title">Akun uji coba</div>
            <div class="login-demo-list">
                <div class="login-demo-item">
                    <i class="bi bi-shield-fill"></i>
                    <span class="code">admin@lab.test</span>
                    <span>/ password — Admin</span>
                </div>
                <div class="login-demo-item">
                    <i class="bi bi-person-badge-fill"></i>
                    <span class="code">laboran@lab.test</span>
                    <span>/ password — Laboran</span>
                </div>
                <div class="login-demo-item">
                    <i class="bi bi-person-fill"></i>
                    <span class="code">mahasiswa1@lab.test</span>
                    <span>/ password — Peminjam</span>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

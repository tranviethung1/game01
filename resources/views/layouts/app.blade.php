<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Support your favorite game by making a donation. Every contribution helps us grow!">
    <title>@yield('title', config('app.name', 'GameDonate')) - Support the Game</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-dark:    #0a0b14;
            --bg-card:    #111225;
            --bg-card2:   #171930;
            --border:     rgba(124, 58, 237, 0.25);
            --purple:     #7c3aed;
            --purple-lt:  #9d5bff;
            --cyan:       #06b6d4;
            --gold:       #f59e0b;
            --green:      #10b981;
            --red:        #ef4444;
            --text:       #e2e8f0;
            --text-muted: #64748b;
            --radius:     14px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-dark);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Background FX ── */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(124,58,237,.18) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 90% 80%, rgba(6,182,212,.1) 0%, transparent 60%);
            pointer-events: none;
        }

        /* ── Navbar ── */
        .navbar {
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem;
            height: 64px;
            background: rgba(10,11,20,.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .navbar-brand {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: 1.3rem;
            background: linear-gradient(135deg, var(--purple-lt), var(--cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: .05em;
        }

        .navbar-nav { display: flex; gap: 0.25rem; }

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            padding: .45rem 1rem;
            border-radius: 8px;
            font-size: .92rem;
            font-weight: 500;
            transition: color .2s, background .2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--text);
            background: rgba(124,58,237,.18);
        }

        /* ── Main Layout ── */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; position: relative; z-index: 1; }

        /* ── Cards ── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.75rem;
        }
        .card-glow { box-shadow: 0 0 40px rgba(124,58,237,.12); }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            padding: .6rem 1.4rem;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: .95rem;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--purple), #5b21b6);
            color: #fff;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(124,58,237,.4); }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
        }
        .btn-outline:hover { border-color: var(--purple); color: var(--purple-lt); }
        .btn-lg { padding: .85rem 2rem; font-size: 1.1rem; }
        .btn-full { width: 100%; }
        .btn:disabled { opacity: .5; cursor: not-allowed; transform: none !important; }

        /* ── Badges ── */
        .badge {
            display: inline-flex; align-items: center;
            padding: .2rem .65rem;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600;
        }
        .badge-success { background: rgba(16,185,129,.15); color: var(--green); border: 1px solid rgba(16,185,129,.3); }
        .badge-warning { background: rgba(245,158,11,.15); color: var(--gold);  border: 1px solid rgba(245,158,11,.3); }
        .badge-danger  { background: rgba(239,68,68,.15);  color: var(--red);   border: 1px solid rgba(239,68,68,.3); }
        .badge-info    { background: rgba(6,182,212,.15);  color: var(--cyan);  border: 1px solid rgba(6,182,212,.3); }

        /* ── Form ── */
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; margin-bottom: .45rem; font-size: .9rem; font-weight: 500; color: #94a3b8; }
        .form-control {
            width: 100%;
            padding: .7rem 1rem;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'Outfit', sans-serif;
            font-size: .95rem;
            transition: border-color .2s;
            outline: none;
        }
        .form-control:focus { border-color: var(--purple); background: rgba(124,58,237,.06); }
        .form-control::placeholder { color: var(--text-muted); }
        .form-error { color: var(--red); font-size: .82rem; margin-top: .3rem; }

        /* ── Tables ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left; padding: .85rem 1rem;
            font-size: .78rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: .08em;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: .85rem 1rem;
            font-size: .92rem;
            border-bottom: 1px solid rgba(255,255,255,.04);
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,.025); }

        /* ── Stats ── */
        .stat-card {
            background: var(--bg-card2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            text-align: center;
        }
        .stat-value {
            font-family: 'Orbitron', monospace;
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--purple-lt), var(--cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat-label { font-size: .82rem; color: var(--text-muted); margin-top: .3rem; font-weight: 500; }

        /* ── Alert ── */
        .alert {
            padding: .9rem 1.1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: .92rem;
        }
        .alert-success { background: rgba(16,185,129,.12); border: 1px solid rgba(16,185,129,.3); color: var(--green); }
        .alert-error   { background: rgba(239,68,68,.12);  border: 1px solid rgba(239,68,68,.3);  color: var(--red); }

        /* ── Pagination ── */
        .pagination { display: flex; gap: .35rem; justify-content: center; margin-top: 1.5rem; }
        .page-link {
            padding: .4rem .8rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            color: var(--text-muted);
            text-decoration: none;
            font-size: .88rem;
            transition: all .2s;
        }
        .page-link:hover, .page-link.active { background: var(--purple); color: #fff; border-color: var(--purple); }

        /* ── Rank Medal ── */
        .medal-1 { color: #fbbf24; }
        .medal-2 { color: #94a3b8; }
        .medal-3 { color: #d97706; }

        /* ── Utilities ── */
        .grid { display: grid; }
        .grid-2 { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        .grid-3 { grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .grid-4 { grid-template-columns: repeat(4, 1fr); gap: 1rem; }
        .flex { display: flex; }
        .flex-center { display: flex; align-items: center; justify-content: center; }
        .items-center { align-items: center; }
        .gap-1 { gap: .5rem; }
        .gap-2 { gap: 1rem; }
        .gap-3 { gap: 1.5rem; }
        .text-center { text-align: center; }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: .85rem; }
        .text-lg { font-size: 1.1rem; }
        .fw-bold { font-weight: 700; }
        .mt-1 { margin-top: .5rem; }
        .mt-2 { margin-top: 1rem; }
        .mt-3 { margin-top: 1.5rem; }
        .mt-4 { margin-top: 2rem; }
        .mb-1 { margin-bottom: .5rem; }
        .mb-2 { margin-bottom: 1rem; }
        .mb-3 { margin-bottom: 1.5rem; }
        .mb-4 { margin-bottom: 2rem; }
        .py-2 { padding-top: 2rem; padding-bottom: 2rem; }
        .py-4 { padding-top: 4rem; padding-bottom: 4rem; }
        .section { padding: 3rem 0; }

        @media (max-width: 768px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .grid-3 { grid-template-columns: 1fr; }
            .grid-2 { grid-template-columns: 1fr; }
            .navbar-nav { gap: 0; }
            .nav-link { padding: .4rem .6rem; font-size: .82rem; }
        }

        /* ── Loading spinner ── */
        .spinner {
            width: 22px; height: 22px;
            border: 3px solid rgba(255,255,255,.2);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Glow text ── */
        .text-gradient {
            background: linear-gradient(135deg, var(--purple-lt), var(--cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ── Separator ── */
        hr { border: none; border-top: 1px solid var(--border); }

        /* ── Toast ── */
        #toast-container {
            position: fixed; bottom: 2rem; right: 2rem; z-index: 999;
            display: flex; flex-direction: column; gap: .75rem;
        }
        .toast {
            padding: .85rem 1.25rem;
            border-radius: 12px;
            font-size: .92rem;
            max-width: 320px;
            animation: slideIn .3s ease;
        }
        .toast-success { background: #065f46; border: 1px solid var(--green); color: #6ee7b7; }
        .toast-error   { background: #7f1d1d; border: 1px solid var(--red);   color: #fca5a5; }
        @keyframes slideIn { from { transform: translateX(120%); opacity: 0; } to { transform: none; opacity: 1; } }
    </style>

    @stack('head')
</head>
<body>

<nav class="navbar">
    <a href="{{ route('home') }}" class="navbar-brand">⚔ GAME<span style="color:var(--cyan)">DONATE</span></a>
    <div class="navbar-nav">
        <a href="{{ route('home') }}"         class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">🏠 Home</a>
        <a href="{{ route('transactions') }}" class="nav-link {{ request()->routeIs('transactions') ? 'active' : '' }}">📋 Transactions</a>
        @auth
        <span style="color:var(--text-muted);font-size:.85rem;padding:.45rem .5rem;">|</span>
        <span style="color:var(--cyan);font-size:.88rem;font-weight:600;padding:.45rem .25rem;">{{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;color:var(--red);font-family:inherit;font-size:.88rem;">Logout</button>
        </form>
        @endauth
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer style="text-align:center; padding:2rem; color: var(--text-muted); font-size:.85rem; border-top:1px solid var(--border); margin-top:4rem;">
    <p>⚔ GameDonate &copy; {{ date('Y') }} — Support the Game you love</p>
    <p class="mt-1">
        <a href="{{ route('terms') }}" style="color:var(--text-muted);text-decoration:underline;">Terms of Service</a>
        &nbsp;·&nbsp;
        <a href="{{ route('refund-policy') }}" style="color:var(--text-muted);text-decoration:underline;">Refund Policy</a>
    </p>
    <p class="mt-1">
        Powered by <a href="https://laravel.com" style="color:var(--purple-lt);text-decoration:none;">Laravel</a> &
        <a href="https://paypal.com" style="color:var(--cyan);text-decoration:none;">PayPal</a> &
        <a href="https://payoneer.com" style="color:#ff6b00;text-decoration:none;">Payoneer</a>
        @if(config('paypal.mode') === 'sandbox' || config('payoneer.mode') === 'sandbox')
            &nbsp;<span class="badge badge-warning">SANDBOX MODE</span>
        @endif
    </p>
</footer>

<div id="toast-container"></div>

<script>
function showToast(message, type = 'success') {
    const el = document.createElement('div');
    el.className = `toast toast-${type}`;
    el.textContent = message;
    document.getElementById('toast-container').appendChild(el);
    setTimeout(() => el.remove(), 4000);
}
</script>

@stack('scripts')
</body>
</html>

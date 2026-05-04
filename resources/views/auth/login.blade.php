<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — GameDonate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg-dark: #0a0b14; --bg-card: #111225; --border: rgba(124,58,237,.25);
            --purple: #7c3aed; --purple-lt: #9d5bff; --cyan: #06b6d4;
            --green: #10b981; --red: #ef4444; --text: #e2e8f0; --text-muted: #64748b;
        }
        body {
            font-family: 'Outfit', sans-serif; background: var(--bg-dark); color: var(--text);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        body::before {
            content: ''; position: fixed; inset: 0; z-index: 0;
            background: radial-gradient(ellipse 80% 50% at 50% -20%, rgba(124,58,237,.18) 0%, transparent 60%),
                        radial-gradient(ellipse 50% 40% at 90% 80%, rgba(6,182,212,.1) 0%, transparent 60%);
            pointer-events: none;
        }
        .login-card {
            position: relative; z-index: 1; width: 100%; max-width: 420px; padding: 2.5rem;
            background: var(--bg-card); border: 1px solid var(--border); border-radius: 18px;
            box-shadow: 0 0 60px rgba(124,58,237,.12);
        }
        .login-title {
            font-family: 'Orbitron', monospace; font-weight: 900; font-size: 1.5rem;
            text-align: center; margin-bottom: .5rem;
            background: linear-gradient(135deg, var(--purple-lt), var(--cyan));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .login-sub { text-align: center; color: var(--text-muted); font-size: .9rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; margin-bottom: .45rem; font-size: .9rem; font-weight: 500; color: #94a3b8; }
        .form-control {
            width: 100%; padding: .75rem 1rem; background: rgba(255,255,255,.04);
            border: 1px solid var(--border); border-radius: 10px; color: var(--text);
            font-family: 'Outfit', sans-serif; font-size: .95rem; outline: none; transition: border-color .2s;
        }
        .form-control:focus { border-color: var(--purple); background: rgba(124,58,237,.06); }
        .btn-login {
            width: 100%; padding: .85rem; border: none; border-radius: 12px; cursor: pointer;
            font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1rem; color: #fff;
            background: linear-gradient(135deg, var(--purple), #5b21b6);
            transition: all .2s; margin-top: .5rem;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(124,58,237,.4); }
        .error-msg { color: var(--red); font-size: .85rem; margin-top: .35rem; }
        .alert-error {
            background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.3);
            color: var(--red); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1.25rem; font-size: .9rem;
        }
        .remember-row { display: flex; align-items: center; gap: .5rem; margin-bottom: 1rem; }
        .remember-row label { font-size: .88rem; color: var(--text-muted); cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1 class="login-title">GAME DONATE</h1>
        <p class="login-sub">Sign in to continue</p>

        @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username"
                       value="{{ old('username') }}" autofocus required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <div class="remember-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn-login">Sign In</button>
        </form>
    </div>
</body>
</html>

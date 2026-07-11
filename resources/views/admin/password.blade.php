<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password - Uhondo Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0a; color: #fff; font-family: Arial, Helvetica, sans-serif; }
        .header { background: #111; border-bottom: 1px solid #222; padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 20px; font-weight: 900; color: #fff; text-decoration: none; }
        .logo span { color: #e50914; }
        .header-right { display: flex; gap: 12px; align-items: center; }
        .header-right a, .header-right form button { color: #888; text-decoration: none; font-size: 13px; padding: 6px 12px; border-radius: 4px; background: none; border: none; cursor: pointer; }
        .header-right a:hover, .header-right form button:hover { color: #fff; background: #222; }
        .main { max-width: 500px; margin: 0 auto; padding: 40px 24px; }
        .card { background: #111; border: 1px solid #222; border-radius: 12px; padding: 32px; }
        .card h1 { font-size: 22px; font-weight: 800; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; color: #888; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 12px 16px; background: #1a1a1a; border: 1px solid #333; border-radius: 6px; color: #fff; font-size: 14px; outline: none; }
        .form-group input:focus { border-color: #e50914; }
        .btn { width: 100%; padding: 12px; background: #e50914; border: none; border-radius: 6px; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #f6121d; }
        .error { color: #e50914; font-size: 13px; margin-bottom: 12px; }
        .status-msg { background: #0f2a0f; border: 1px solid #1a4a1a; color: #4caf50; padding: 12px 16px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ route('admin.dashboard') }}" class="logo">uhondo<span>.</span> admin</a>
        <div class="header-right">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="/">View Site</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </header>
    <main class="main">
        @if(session('status'))
            <div class="status-msg">{{ session('status') }}</div>
        @endif
        <div class="card">
            <h1>Change Password</h1>
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            <form method="POST">
                @csrf
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" required minlength="8">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="password_confirmation" required minlength="8">
                </div>
                <button type="submit" class="btn">Update Password</button>
            </form>
        </div>
    </main>
</body>
</html>

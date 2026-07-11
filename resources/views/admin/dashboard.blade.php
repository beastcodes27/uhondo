<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Uhondo Admin</title>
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
        .main { max-width: 1000px; margin: 0 auto; padding: 40px 24px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px; }
        .stat-card { background: #111; border: 1px solid #222; border-radius: 8px; padding: 24px; }
        .stat-card .num { font-size: 32px; font-weight: 800; color: #e50914; }
        .stat-card .label { font-size: 13px; color: #666; margin-top: 4px; }
        .status-msg { background: #0f2a0f; border: 1px solid #1a4a1a; color: #4caf50; padding: 12px 16px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ route('admin.dashboard') }}" class="logo">uhondo<span>.</span> admin</a>
        <div class="header-right">
            <a href="{{ route('admin.password') }}">Change Password</a>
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
        <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 24px;">Dashboard</h1>
        <div class="stats">
            <div class="stat-card">
                <div class="num">{{ \App\Models\Video::count() }}</div>
                <div class="label">Total Videos</div>
            </div>
            <div class="stat-card">
                <div class="num">{{ \App\Models\Category::count() }}</div>
                <div class="label">Categories</div>
            </div>
            <div class="stat-card">
                <div class="num">{{ \App\Models\Video::sum('views') }}</div>
                <div class="label">Total Views</div>
            </div>
        </div>
    </main>
</body>
</html>

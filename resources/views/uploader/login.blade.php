<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uploader Login - Uhondo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0a; color: #fff; font-family: Arial, Helvetica, sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-box { background: #111; padding: 40px; border-radius: 12px; width: 100%; max-width: 400px; border: 1px solid #222; }
        .login-box h1 { font-size: 24px; font-weight: 800; margin-bottom: 4px; text-align: center; }
        .login-box h1 span { color: #e50914; }
        .login-box .sub { text-align: center; color: #555; font-size: 13px; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; color: #888; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 12px 16px; background: #1a1a1a; border: 1px solid #333; border-radius: 6px; color: #fff; font-size: 14px; outline: none; }
        .form-group input:focus { border-color: #e50914; }
        .btn { width: 100%; padding: 12px; background: #e50914; border: none; border-radius: 6px; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #f6121d; }
        .error { color: #e50914; font-size: 13px; margin-bottom: 12px; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 16px; color: #555; font-size: 13px; text-decoration: none; }
        .back-link:hover { color: #888; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>uhondo<span>.</span></h1>
        <div class="sub">Uploader Login</div>
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form method="POST">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required autocomplete="email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn">Sign In</button>
        </form>
        <a href="/" class="back-link">&larr; Back to site</a>
    </div>
</body>
</html>

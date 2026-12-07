<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload Video - Uhondo</title>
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
        .main { max-width: 600px; margin: 0 auto; padding: 40px 24px; }
        .card { background: #111; border: 1px solid #222; border-radius: 12px; padding: 32px; }
        .card h1 { font-size: 22px; font-weight: 800; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; color: #888; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 16px; background: #1a1a1a; border: 1px solid #333; border-radius: 6px; color: #fff; font-size: 14px; outline: none; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #e50914; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-group select option { background: #1a1a1a; }
        .btn { width: 100%; padding: 12px; background: #e50914; border: none; border-radius: 6px; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #f6121d; }
        .error { color: #e50914; font-size: 13px; margin-bottom: 12px; }
        .back { display: block; margin-top: 16px; color: #555; text-align: center; font-size: 13px; text-decoration: none; }
        .back:hover { color: #888; }
        .progress-wrap { display: none; margin-top: 16px; }
        .progress-track { background: #1a1a1a; height: 10px; border-radius: 6px; overflow: hidden; }
        .progress-bar { height: 100%; width: 0%; background: #e50914; transition: width 0.2s ease; }
        .progress-text { font-size: 12px; color: #888; margin-top: 6px; text-align: center; }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ route('uploader.dashboard') }}" class="logo">uhondo<span>.</span></a>
        <div class="header-right">
            <a href="/">View Site</a>
            <form method="POST" action="{{ route('uploader.logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </header>
    <main class="main">
        <div class="card">
            <h1>Upload Video</h1>
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"></textarea>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" required>
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Video File</label>
                    <input type="file" name="video" accept="video/*" required>
                </div>
                <div class="form-group">
                    <label>Thumbnail (optional — auto-extracted if empty)</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Duration (optional)</label>
                    <input type="text" name="duration" placeholder="e.g. 5:30">
                </div>
                <button type="submit" class="btn">Upload</button>
            </form>
            <div class="progress-wrap" id="progress-wrap">
                <div class="progress-track"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">0%</div>
            </div>
            <a href="{{ route('uploader.dashboard') }}" class="back">&larr; Back to dashboard</a>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.querySelector('form[enctype="multipart/form-data"]');
            if (!form) return;
            var wrap = document.getElementById('progress-wrap');
            var bar = document.getElementById('progress-bar');
            var txt = document.getElementById('progress-text');
            var btn = form.querySelector('.btn');

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                wrap.style.display = 'block';
                btn.disabled = true;
                btn.textContent = 'Uploading...';

                xhr.upload.addEventListener('progress', function (evt) {
                    if (evt.lengthComputable) {
                        var pct = Math.round((evt.loaded / evt.total) * 100);
                        bar.style.width = pct + '%';
                        txt.textContent = pct + '%';
                    }
                });

                xhr.onload = function () {
                    if (xhr.status === 200) {
                        if (xhr.responseURL && xhr.responseURL.indexOf('dashboard') !== -1) {
                            window.location.href = xhr.responseURL;
                        } else {
                            window.location.reload();
                        }
                    } else {
                        txt.textContent = 'Upload failed. Please try again.';
                        btn.disabled = false;
                        btn.textContent = 'Upload';
                    }
                };

                xhr.onerror = function () {
                    txt.textContent = 'Network error. Please try again.';
                    btn.disabled = false;
                    btn.textContent = 'Upload';
                };

                xhr.send(new FormData(form));
            });
        });
    </script>
</body>
</html>

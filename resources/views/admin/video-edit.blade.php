<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Video - Uhondo Admin</title>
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
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ route('admin.dashboard') }}" class="logo">uhondo<span>.</span> admin</a>
        <div class="header-right">
            <a href="/">View Site</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </header>
    <main class="main">
        <div class="card">
            <h1>Edit Video</h1>
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $video->title }}" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description">{{ $video->description }}</textarea>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $video->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Video File (leave empty to keep current)</label>
                    <input type="file" name="video" accept="video/*">
                    <div style="font-size: 12px; color: #555; margin-top: 4px;">Current: {{ basename($video->video_url) }}</div>
                </div>
                <div class="form-group">
                    <label>Thumbnail (leave empty to keep current)</label>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Duration</label>
                    <input type="text" name="duration" value="{{ $video->duration }}">
                </div>
                <button type="submit" class="btn">Update</button>
            </form>
            <a href="{{ route('admin.dashboard') }}" class="back">&larr; Back to dashboard</a>
        </div>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uploader Dashboard - Uhondo</title>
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
        .status-msg { background: #0f2a0f; border: 1px solid #1a4a1a; color: #4caf50; padding: 12px 16px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; }
        .nav-links { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
        .nav-links a { color: #888; text-decoration: none; font-size: 13px; padding: 8px 16px; border-radius: 6px; background: #1a1a1a; border: 1px solid #2a2a2a; }
        .nav-links a:hover { background: #e50914; color: #fff; border-color: #e50914; }
        .table { width: 100%; border-collapse: collapse; }
        .table th { text-align: left; padding: 12px 16px; font-size: 12px; color: #666; text-transform: uppercase; border-bottom: 1px solid #222; }
        .table td { padding: 12px 16px; font-size: 14px; border-bottom: 1px solid #1a1a1a; }
        .table tr:hover td { background: #111; }
        .btn-sm { padding: 6px 12px; border-radius: 4px; font-size: 12px; border: none; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-edit { background: #2a2a2a; color: #fff; }
        .btn-edit:hover { background: #444; }
        .btn-danger { background: #e50914; color: #fff; }
        .btn-danger:hover { background: #f6121d; }
        .btn-primary { background: #e50914; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; display: inline-block; }
        .btn-primary:hover { background: #f6121d; }
        .empty { text-align: center; padding: 40px; color: #555; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin-bottom: 24px; }
        .stat-card { background: #111; border: 1px solid #222; border-radius: 8px; padding: 20px; text-align: center; }
        .stat-card .num { font-size: 28px; font-weight: 800; color: #e50914; }
        .stat-card .label { font-size: 12px; color: #666; margin-top: 4px; }
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 100; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal-box { background: #111; border: 1px solid #222; border-radius: 12px; padding: 32px; max-width: 420px; width: 90%; text-align: center; }
        .modal-box h3 { font-size: 20px; font-weight: 700; margin-bottom: 8px; }
        .modal-box p { color: #888; font-size: 14px; margin-bottom: 24px; line-height: 1.5; }
        .modal-actions { display: flex; gap: 10px; justify-content: center; }
        .modal-actions button { padding: 10px 24px; border-radius: 6px; font-size: 14px; font-weight: 600; border: none; cursor: pointer; }
        .modal-actions .btn-cancel { background: #2a2a2a; color: #aaa; }
        .modal-actions .btn-cancel:hover { background: #3a3a3a; color: #fff; }
        .modal-actions .btn-confirm { background: #e50914; color: #fff; }
        .modal-actions .btn-confirm:hover { background: #f6121d; }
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
        @if(session('status'))
            <div class="status-msg">{{ session('status') }}</div>
        @endif
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h1 style="font-size: 28px; font-weight: 800;">My Videos</h1>
            <a href="{{ route('uploader.upload') }}" class="btn-primary">+ Upload Video</a>
        </div>
        <div class="stats">
            <div class="stat-card">
                <div class="num">{{ $videos->total() }}</div>
                <div class="label">Total Videos</div>
            </div>
            <div class="stat-card">
                <div class="num">{{ $videos->sum('views') }}</div>
                <div class="label">Total Views</div>
            </div>
        </div>
        @if($videos->count() > 0)
            <table class="table">
                <thead>
                    <tr><th>Title</th><th>Category</th><th>Views</th><th>Duration</th><th>Uploaded</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($videos as $v)
                        <tr>
                            <td>{{ $v->title }}</td>
                            <td>{{ $v->category->name }}</td>
                            <td>{{ number_format($v->views) }}</td>
                            <td>{{ $v->duration }}</td>
                            <td>{{ $v->created_at->format('M d, Y') }}</td>
                            <td style="display: flex; gap: 6px;">
                                <a href="{{ route('uploader.videos.edit', $v) }}" class="btn-sm btn-edit">Edit</a>
                                <button class="btn-sm btn-danger" onclick="showModal('Delete Video', 'Delete {{ $v->title }}? This cannot be undone.', function() { document.getElementById('vid-del-{{ $v->id }}').submit(); })">Delete</button>
                                <form method="POST" id="vid-del-{{ $v->id }}" action="{{ route('uploader.videos.destroy', $v) }}" style="display:none">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="display: flex; justify-content: center; gap: 4px; margin-top: 20px;">
                {{ $videos->links() }}
            </div>
        @else
            <div class="empty">No videos uploaded yet.</div>
        @endif
    </main>

    <div class="modal-overlay" id="confirmModal">
        <div class="modal-box">
            <h3 id="modalTitle">Confirm</h3>
            <p id="modalMessage">Are you sure?</p>
            <div class="modal-actions">
                <button class="btn-cancel" id="modalCancel">Cancel</button>
                <button class="btn-confirm" id="modalConfirm">Confirm</button>
            </div>
        </div>
    </div>

    <script>
        let modalCallback = null;
        function showModal(title, message, cb) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalMessage').textContent = message;
            document.getElementById('confirmModal').classList.add('open');
            modalCallback = cb;
        }
        document.getElementById('modalCancel').addEventListener('click', function() {
            document.getElementById('confirmModal').classList.remove('open');
            modalCallback = null;
        });
        document.getElementById('modalConfirm').addEventListener('click', function() {
            document.getElementById('confirmModal').classList.remove('open');
            if (modalCallback) modalCallback();
            modalCallback = null;
        });
        document.getElementById('confirmModal').addEventListener('click', function(e) {
            if (e.target === this) { this.classList.remove('open'); modalCallback = null; }
        });
    </script>
</body>
</html>

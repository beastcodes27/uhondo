<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Uhondo - Video Platform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0a; color: #fff; font-family: Arial, Helvetica, sans-serif; }
        .header { background: #111; border-bottom: 1px solid #222; position: sticky; top: 0; z-index: 50; }
        .header-inner { max-width: 1400px; margin: 0 auto; padding: 12px 20px; display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 24px; font-weight: 900; color: #fff; text-decoration: none; letter-spacing: -0.5px; }
        .logo span { color: #e50914; }
        .hamburger { display: none; flex-direction: column; gap: 4px; background: none; border: none; cursor: pointer; padding: 4px; }
        .hamburger span { width: 22px; height: 2px; background: #fff; border-radius: 2px; transition: 0.3s; }
        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(4px, 4px); }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(4px, -4px); }
        .search-form { display: flex; align-items: center; gap: 0; flex: 1; max-width: 500px; margin: 0 20px; }
        .search-form input { width: 100%; padding: 10px 16px; background: #222; border: 1px solid #333; border-radius: 4px 0 0 4px; color: #fff; font-size: 14px; outline: none; }
        .search-form input:focus { border-color: #e50914; }
        .search-form button { padding: 10px 20px; background: #e50914; border: none; border-radius: 0 4px 4px 0; color: #fff; cursor: pointer; font-weight: 600; }
        .nav-links { display: flex; gap: 8px; }
        .nav-links a { color: #888; text-decoration: none; font-size: 13px; padding: 6px 12px; border-radius: 4px; transition: all 0.2s; }
        .nav-links a:hover { color: #fff; background: #222; }
        .mobile-menu { display: none; position: fixed; top: 57px; left: 0; right: 0; bottom: 0; background: #0a0a0a; z-index: 40; padding: 20px; flex-direction: column; gap: 16px; overflow-y: auto; }
        .mobile-menu.open { display: flex; }
        .mobile-menu a { color: #ccc; text-decoration: none; font-size: 16px; padding: 12px 16px; border-radius: 8px; background: #111; }
        .mobile-menu a:hover { background: #e50914; color: #fff; }
        .main { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .categories-bar { display: flex; gap: 8px; overflow-x: auto; padding: 12px 0; margin-bottom: 20px; scrollbar-width: none; }
        .categories-bar::-webkit-scrollbar { display: none; }
        .categories-bar a { white-space: nowrap; padding: 8px 16px; background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 20px; color: #aaa; text-decoration: none; font-size: 13px; transition: all 0.2s; }
        .categories-bar a:hover, .categories-bar a.active { background: #e50914; border-color: #e50914; color: #fff; }
        .video-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
        @media (max-width: 640px) {
            .hamburger { display: flex; }
            .nav-links { display: none; }
            .search-form { margin: 0 10px; }
            .search-form input { font-size: 13px; padding: 8px 12px; }
            .search-form button { padding: 8px 12px; font-size: 13px; }
            .header-inner { padding: 10px 12px; }
            .video-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; }
            .main { padding: 12px; }
            .video-info h1 { font-size: 18px; }
            .page-title { font-size: 22px; }
            .card-body { padding: 8px; }
            .card-body h3 { font-size: 13px; }
            .categories-bar { padding: 8px 0; }
            .categories-bar a { font-size: 12px; padding: 6px 12px; }
        }
        .video-card { background: #111; border-radius: 8px; overflow: hidden; transition: transform 0.2s; cursor: pointer; }
        .video-card:hover { transform: translateY(-2px); }
        .video-card:hover .thumb img { transform: scale(1.05); }
        .thumb { position: relative; overflow: hidden; aspect-ratio: 16/9; background: #1a1a1a; }
        .thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .duration { position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.85); padding: 2px 6px; border-radius: 3px; font-size: 12px; font-weight: 600; }
        .card-body { padding: 12px; }
        .card-body h3 { font-size: 14px; font-weight: 600; margin-bottom: 4px; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .card-body .meta { font-size: 12px; color: #666; }
        .card-body .meta span { margin-right: 8px; }
        .video-player-wrapper { background: #000; border-radius: 8px; overflow: hidden; margin-bottom: 20px; }
        .video-player-wrapper video { width: 100%; display: block; max-height: 70vh; }
        .video-info { margin-bottom: 24px; }
        .video-info h1 { font-size: 22px; font-weight: 700; margin-bottom: 8px; }
        .video-info .meta { color: #666; font-size: 13px; display: flex; gap: 16px; align-items: center; }
        .video-info .description { margin-top: 16px; padding: 16px; background: #111; border-radius: 8px; color: #aaa; font-size: 14px; line-height: 1.6; }
        .section-title { font-size: 20px; font-weight: 700; margin-bottom: 16px; }
        .pagination { display: flex; justify-content: center; gap: 4px; margin-top: 32px; }
        .pagination a, .pagination span { padding: 8px 14px; background: #1a1a1a; border-radius: 4px; color: #aaa; text-decoration: none; font-size: 13px; }
        .pagination a:hover { background: #e50914; color: #fff; }
        .pagination .active { background: #e50914; color: #fff; }
        .footer { text-align: center; padding: 32px 20px; color: #444; font-size: 12px; border-top: 1px solid #1a1a1a; margin-top: 40px; }
        .page-title { font-size: 28px; font-weight: 800; margin-bottom: 20px; }
        .page-title small { font-size: 16px; font-weight: 400; color: #666; }
        .empty-state { text-align: center; padding: 60px 20px; color: #555; }
        .empty-state p { font-size: 18px; margin-bottom: 8px; }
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
        <div class="header-inner">
            <a href="{{ route('home') }}" class="logo">uhondo<span>.</span></a>
            <form class="search-form" action="{{ route('search') }}" method="GET">
                <input type="text" name="q" placeholder="Search videos..." value="{{ request('q') }}">
                <button type="submit">Search</button>
            </form>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <nav class="nav-links">
                <a href="{{ route('home') }}">Home</a>
            </nav>
        </div>
        <div class="mobile-menu" id="mobileMenu">
            <a href="{{ route('home') }}">Home</a>
            @foreach(\App\Models\Category::all() as $cat)
                <a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} Uhondo. All rights reserved. Not an adult site.
    </footer>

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
        document.getElementById('hamburger').addEventListener('click', function() {
            this.classList.toggle('active');
            document.getElementById('mobileMenu').classList.toggle('open');
        });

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
            if (e.target === this) {
                this.classList.remove('open');
                modalCallback = null;
            }
        });
    </script>
</body>
</html>

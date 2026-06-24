<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Solo FloodTrack | Analisis Risiko Banjir Surakarta</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet Draw CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: #0d1117;
            color: #e6edf3;
        }
        [data-theme="light"] body {
            background: #f6f8fa;
            color: #1f2328;
        }
        [data-theme="light"] .navbar { background:#fff;border-color:#d0d7de; }
        [data-theme="light"] .navbar h1 { color:#d63031; }
        [data-theme="light"] .navbar h1 small { color:#656d76; }
        [data-theme="light"] .sidebar { background:#fff;border-color:#d0d7de; }
        [data-theme="light"] .sidebar-header { background:#f6f8fa;border-color:#d0d7de; }
        [data-theme="light"] .sidebar-header h3 { color:#1f2328; }
        [data-theme="light"] .sidebar-header #featureCount { color:#fff; }
        [data-theme="light"] .feature-item { background:#f6f8fa;border-color:#d0d7de; }
        [data-theme="light"] .feature-item .name { color:#1f2328; }
        [data-theme="light"] .feature-item .desc { color:#656d76; }
        [data-theme="light"] .feature-item:hover { border-color:var(--accent);background:#fff; }
        [data-theme="light"] .feature-item.active { background:#e8eaed;border-color:#d63031; }
        [data-theme="light"] .feature-item.active .name { color:#1f2328; }
        [data-theme="light"] .feature-item.active .desc { color:#57606a; }
        [data-theme="light"] .empty-state { color:#656d76; }
        [data-theme="light"] .leaflet-control-layers { background:#fff!important;border-color:#d0d7de!important;color:#1f2328!important; }
        [data-theme="light"] .leaflet-control-layers label { color:#1f2328!important; }
        [data-theme="light"] .leaflet-control-layers-expanded { background:#fff!important; }
        [data-theme="light"] .leaflet-control-layers-separator { border-top-color:#d0d7de!important; }
        [data-theme="light"] .leaflet-control-layers-toggle { background-color:#fff!important;border-color:#d0d7de!important; }
        [data-theme="light"] .leaflet-draw-toolbar a { background-color:#fff!important;border-color:#d0d7de!important;color:#1f2328!important; }
        [data-theme="light"] .leaflet-draw-toolbar a:hover { background-color:#f6f8fa!important; }
        [data-theme="light"] .leaflet-draw-actions a { background-color:#fff!important;color:#1f2328!important;border-color:#d0d7de!important; }
        [data-theme="light"] .modal-dialog { background:#fff;border-color:#d0d7de; }
        [data-theme="light"] .modal-dialog h3 { color:#d63031; }
        [data-theme="light"] .modal-dialog .subtitle { color:#656d76; }
        [data-theme="light"] .modal-dialog label { color:#57606a; }
        [data-theme="light"] .modal-dialog input, [data-theme="light"] .modal-dialog textarea { background:#f6f8fa;border-color:#d0d7de;color:#1f2328; }
        [data-theme="light"] .modal-overlay { background:rgba(0,0,0,0.4); }
        [data-theme="light"] .toast { box-shadow:0 6px 20px rgba(0,0,0,0.15); }
        [data-theme="light"] .leaflet-popup-content-wrapper { background:#fff!important;color:#1f2328!important; }
        [data-theme="light"] .leaflet-popup-tip { background:#fff!important; }
        [data-theme="light"] .alert-bar { opacity:0.9; }
        /* Navbar link & user pill overrides */
        [data-theme="light"] .nav-pill { background:rgba(0,0,0,0.04)!important;border-color:#d0d7de!important; }
        [data-theme="light"] .nav-pill:hover { background:rgba(255,107,107,0.06)!important;border-color:rgba(255,107,107,0.3)!important; }
        [data-theme="light"] .nav-username { color:#1f2328!important; }
        [data-theme="light"] .nav-link { color:#656d76!important; }
        [data-theme="light"] .nav-link.active { color:#d63031!important; }
        [data-theme="light"] .nav-theme-btn { color:#656d76!important;border-color:#d0d7de!important; }
        [data-theme="light"] .nav-avatar-placeholder { background:rgba(0,0,0,0.06)!important;color:rgba(0,0,0,0.4)!important; }
        [data-theme="light"] .nav-logout { color:#656d76!important;border-color:#d0d7de!important; }
        [data-theme="light"] .btn-cancel { background:#e8eaed;color:#1f2328;border-color:#d0d7de; }
        [data-theme="light"] .btn-cancel:hover { background:#d0d7de;color:#000; }

        /* Toast */
        .toast-container { position:fixed;top:16px;right:20px;z-index:99999;display:flex;flex-direction:column;gap:8px; }
        .toast { padding:12px 20px;border-radius:8px;color:#fff;font-weight:600;font-size:0.85rem;display:flex;align-items:center;gap:10px;animation:slideIn 0.3s ease,fadeOut 0.3s ease 2.7s forwards;box-shadow:0 6px 20px rgba(0,0,0,0.4);min-width:260px; }
        .toast.success { background:#2ed573; }
        .toast.error { background:#ff4757; }
        .toast.info { background:#3742fa; }
        @keyframes slideIn { from{transform:translateX(120%);opacity:0} to{transform:translateX(0);opacity:1} }
        @keyframes fadeOut { from{opacity:1} to{opacity:0;transform:translateX(20px)} }

        /* Alert Bar */
        .alert-bar {
            background: linear-gradient(90deg, #ff4757, #ff6b6b);
            text-align: center;
            padding: 8px;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            animation: alertPulse 2s infinite;
        }
        @keyframes alertPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }

        /* Navbar */
        .navbar {
            background: #161b22;
            border-bottom: 1px solid #21262d;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 15px rgba(0,0,0,0.3);
            z-index: 1000;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand .logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, #1e90ff, #00bcd4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        .navbar h1 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ff6b6b;
        }
        .navbar h1 small {
            display: block;
            font-size: 0.65rem;
            color: #8b949e;
            font-weight: 400;
        }
        [data-theme="light"] .navbar h1 { color: #d63031; }
        [data-theme="light"] .navbar h1 small { color: #656d76; }
        .navbar .badge {
            background: #ff4757;
            color: #fff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            animation: alertPulse 2s infinite;
        }

        /* Layout */
        .main-container {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 340px;
            background: #161b22;
            color: #e6edf3;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #21262d;
            transition: width 0.3s;
        }
        .sidebar-header {
            padding: 16px 20px;
            border-bottom: 1px solid #21262d;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #ff6b6b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1c2333;
        }
        .sidebar-header .count {
            font-size: 0.8rem;
            background: linear-gradient(135deg, #ff4757, #ff6b6b);
            padding: 4px 14px;
            border-radius: 14px;
            color: #fff;
            font-weight: 800;
            min-width: 32px;
            text-align: center;
            box-shadow: 0 0 14px rgba(255,71,87,0.5), 0 0 28px rgba(255,71,87,0.2);
            animation: countGlow 2s infinite alternate;
            transition: transform 0.2s ease, box-shadow 0.3s ease;
        }
        @keyframes countGlow {
            from { box-shadow: 0 0 14px rgba(255,71,87,0.5), 0 0 28px rgba(255,71,87,0.2); }
            to { box-shadow: 0 0 22px rgba(255,71,87,0.7), 0 0 40px rgba(255,107,107,0.35); }
        }
        [data-theme="light"] .sidebar-header .count {
            background: linear-gradient(135deg, #ff6b6b, #ff9f43);
            color: #fff;
            box-shadow: 0 2px 8px rgba(255,107,107,0.3);
            animation: none;
        }
        .feature-list { flex: 1; overflow-y: auto; padding: 8px; }
        .feature-item {
            background: #0d1117;
            border: 1px solid #21262d;
            border-left: 3px solid transparent;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 6px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .feature-item:hover { border-color: rgba(255,255,255,0.15); transform: translateX(3px); }
        .feature-item.active { background: #0a0e14; }
        .feature-item.active .name { color: #fff; }
        .feature-item.active .desc { color: #aaa; }
        .feature-item.active[data-type="Point"] { border-color: #ff4757; border-left-color: #ff4757; box-shadow: 0 0 12px rgba(255,71,87,0.2); }
        .feature-item.active[data-type="LineString"] { border-color: #1e90ff; border-left-color: #1e90ff; box-shadow: 0 0 12px rgba(30,144,255,0.2); }
        .feature-item.active[data-type="Polygon"], .feature-item.active[data-type="Rectangle"], .feature-item.active[data-type="Circle"] { border-color: #ffa502; border-left-color: #ffa502; box-shadow: 0 0 12px rgba(255,165,2,0.2); }
        .feature-item .name { font-weight: 600; font-size: 0.85rem; margin-bottom: 3px; color: #e6edf3; transition: color 0.2s; }
        .feature-item .desc { font-size: 0.75rem; color: #8b949e; transition: color 0.2s; }
        .type-Point { background: #ff4757; color: #fff; }
        .type-LineString { background: #1e90ff; color: #fff; }
        .type-Polygon { background: #ffa502; color: #1a1a2e; font-weight: 700; }
        .type-Rectangle, .type-Circle { background: #2ed573; color: #0d1117; }
        .feature-item .delete-btn { position: absolute; top: 6px; right: 6px; background: none; border: none; color: #8b949e; cursor: pointer; font-size: 0.85rem; padding: 2px 6px; border-radius: 4px; transition: all 0.2s; }
        .feature-item .delete-btn:hover { color: #ff4757; background: rgba(255,71,87,0.12); }
        .feature-item .edit-btn { position: absolute; top: 6px; right: 34px; background: none; border: none; color: #ffa502; cursor: pointer; font-size: 0.85rem; padding: 2px 6px; border-radius: 4px; transition: all 0.2s; }
        .feature-item .edit-btn:hover { background: rgba(255,165,2,0.12); }
        }
        .feature-list {
            flex: 1;
            overflow-y: auto;
            padding: 8px;
        }
        .feature-item {
            background: #1a1a2e;
            border: 1px solid #0f3460;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .feature-item:hover {
            border-color: #e94560;
            transform: translateX(3px);
            box-shadow: 0 2px 12px rgba(233, 69, 96, 0.15);
        }
        .feature-item.active {
            border-color: #e94560;
            background: #1f2b47;
        }
        .feature-item .name {
            font-weight: 600;
            font-size: 0.9rem;
            color: #eaeaea;
            margin-bottom: 4px;
        }
        .feature-item .type-badge {
            display: inline-block;
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .type-Point { background: #e94560; color: #fff; }
        .type-LineString { background: #0f3460; color: #7ec8e3; }
        .type-Polygon { background: #533483; color: #c1aef0; }
        .type-Rectangle { background: #16697a; color: #82c9d8; }
        .type-Circle { background: #d4a017; color: #fff; }
        .feature-item .delete-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 1rem;
            padding: 2px 6px;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .feature-item .delete-btn:hover {
            color: #e94560;
            background: rgba(233, 69, 96, 0.15);
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }
        .empty-state .icon { font-size: 3rem; margin-bottom: 10px; }

        /* Map */
        #map {
            flex: 1;
            z-index: 1;
        }

        /* Attribution */
        .leaflet-draw-toolbar { margin-top: 0 !important; }
        .leaflet-draw-actions a { background-color: #1a1a2e !important; color: #eaeaea !important; }

        /* Layer Control Styling */
        .leaflet-control-layers {
            background: #16213e !important;
            border: 1px solid #0f3460 !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 16px rgba(0,0,0,0.4) !important;
            font-family: 'Segoe UI', system-ui, sans-serif !important;
            color: #eaeaea !important;
        }
        .leaflet-control-layers:hover {
            border-color: #e94560 !important;
        }
        .leaflet-control-layers-list {
            margin-bottom: 0 !important;
        }
        .leaflet-control-layers-selector {
            accent-color: #e94560;
        }
        .leaflet-control-layers label {
            color: #eaeaea !important;
            font-size: 0.85rem !important;
            padding: 4px 8px !important;
            margin: 0 !important;
            transition: background 0.15s;
            border-radius: 4px;
        }
        .leaflet-control-layers label:hover {
            background: rgba(233,69,96,0.08);
        }
        .leaflet-control-layers-separator {
            border-top: 1px solid #0f3460 !important;
            margin: 4px 0 !important;
        }
        .leaflet-control-layers-toggle {
            background-color: #1a1a2e !important;
            border: 1px solid #0f3460 !important;
            border-radius: 6px !important;
        }
        .leaflet-control-layers-expanded {
            padding: 8px !important;
            background: #16213e !important;
            border-radius: 8px !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container { flex-direction: column; }
            .sidebar { width: 100%; max-height: 250px; }
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-dialog {
            background: #16213e;
            border: 1px solid #0f3460;
            border-radius: 12px;
            padding: 24px;
            width: 400px;
            max-width: 90vw;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            animation: modalIn 0.2s ease;
        }
        @keyframes modalIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .modal-dialog h3 {
            color: #e94560;
            margin-bottom: 6px;
            font-size: 1.1rem;
        }
        .modal-dialog .subtitle {
            color: #888;
            font-size: 0.8rem;
            margin-bottom: 16px;
        }
        .modal-dialog label {
            display: block;
            color: #aaa;
            font-size: 0.8rem;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .modal-dialog input, .modal-dialog textarea {
            width: 100%;
            padding: 10px 12px;
            background: #1a1a2e;
            border: 1px solid #0f3460;
            border-radius: 6px;
            color: #eaeaea;
            font-size: 0.9rem;
            margin-bottom: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .modal-dialog input:focus, .modal-dialog textarea:focus {
            border-color: #e94560;
        }
        .modal-dialog textarea { resize: vertical; min-height: 60px; }
        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .btn-cancel {
            background: #30363d;
            color: #e6edf3;
            border: 1px solid #444;
        }
        .btn-cancel:hover { color: #fff; border-color: #888; background: #444; }
        .btn-save {
            background: #e94560;
            color: #fff;
        }
        .btn-save:hover { background: #d63851; }

        /* Navbar links — dark defaults */
        .nav-link { color:#8b949e; }
        .nav-link.active { color:#ff6b6b;background:rgba(255,107,107,0.1); }
        .nav-pill { background:rgba(255,255,255,0.06);border:1px solid #30363d; }
        .nav-username { color:#e6edf3; }
        .nav-avatar-placeholder { background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.5); }
        .nav-theme-btn { color:#8b949e;border:1px solid #30363d; }
        .nav-logout { color:#8b949e;border:1px solid #30363d; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-brand">
            <div class="logo-icon"><i class="fas fa-water"></i></div>
            <h1>Solo FloodTrack<small>Monitoring Titik Genangan & Risiko Banjir Surakarta</small></h1>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <a href="{{ route('home') }}" style="text-decoration:none;font-size:0.82rem;padding:6px 14px;border-radius:6px;" class="nav-link"><i class="fas fa-house"></i> Beranda</a>
            <a href="{{ route('peta') }}" style="text-decoration:none;font-size:0.82rem;font-weight:700;padding:6px 14px;border-radius:6px;" class="nav-link active"><i class="fas fa-map"></i> Peta</a>
            <a href="{{ route('tabel') }}" style="text-decoration:none;font-size:0.82rem;padding:6px 14px;border-radius:6px;" class="nav-link"><i class="fas fa-table"></i> Data</a>
            <button onclick="toggleTheme()" style="background:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:0.82rem;" class="nav-theme-btn">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            @auth
                <a href="{{ route('profile') }}" style="display:flex;align-items:center;gap:8px;padding:4px 12px;border-radius:18px;text-decoration:none;transition:all 0.2s;" class="nav-pill" onmouseover="this.style.borderColor='rgba(255,107,107,0.4)';this.style.background='rgba(255,107,107,0.08)';" onmouseout="this.style.borderColor='';this.style.background='';">
                    <div style="width:26px;height:26px;border-radius:50%;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;" class="nav-avatar-placeholder">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <i class="fas fa-user" style="font-size:0.7rem;"></i>
                        @endif
                    </div>
                    <span class="nav-username" style="font-size:0.76rem;font-weight:600;max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ Auth::user()->username ?? Auth::user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:0.82rem;" class="nav-logout"><i class="fas fa-right-from-bracket"></i></button>
                </form>
            @else
                <a href="{{ route('login') }}" style="color:#8b949e;text-decoration:none;font-size:0.78rem;padding:4px 10px;border:1px solid #30363d;border-radius:6px;">Login</a>
            @endauth
            <button id="sidebarToggle" title="Sembunyikan sidebar" style="background:none;border:none;color:#8b949e;cursor:pointer;font-size:1.1rem;padding:2px 6px;"><i class="fas fa-angles-left"></i></button>
        </div>
    </nav>

    <div class="main-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-database"></i> Data Bencana
                <span class="count" id="featureCount">0</span>
            </div>
            <div class="feature-list" id="featureList">
                <div class="empty-state">
                    <div class="icon"><i class="fas fa-map"></i></div>
                    <p>Memuat data bencana...</p>
                </div>
            </div>
        </aside>

        <!-- Map -->
        <div id="map"></div>
    </div>

    <div class="toast-container" id="toastContainer"></div>

    <!-- Save Feature Modal -->
    <div class="modal-overlay" id="saveModal">
        <div class="modal-dialog">
            <h3><i class="fas fa-floppy-disk"></i> Simpan Fitur</h3>
            <p class="subtitle" id="modalType"></p>
            <label for="featureName">Nama</label>
            <input type="text" id="featureName" placeholder="Masukkan nama fitur..." autofocus>
            <label for="featureDesc">Deskripsi (opsional)</label>
            <textarea id="featureDesc" placeholder="Tambahkan deskripsi..."></textarea>
            <label for="featureImage">Gambar (opsional)</label>
            <input type="file" id="featureImage" accept="image/*" style="padding:8px;">
            <div class="modal-actions">
                <button class="btn btn-cancel" id="btnCancel"><i class="fas fa-times"></i> Batal</button>
                <button class="btn btn-save" id="btnSave">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Edit Feature Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal-dialog" style="max-width:480px;">
            <h3><i class="fas fa-pen-to-square"></i> Edit Fitur</h3>
            <p class="subtitle" id="editModalType"></p>
            <label for="editFeatureName">Nama</label>
            <input type="text" id="editFeatureName" placeholder="Masukkan nama fitur...">
            <label for="editFeatureDesc">Deskripsi (opsional)</label>
            <textarea id="editFeatureDesc" placeholder="Tambahkan deskripsi..."></textarea>
            <label for="editFeatureImage">Ganti Gambar (opsional)</label>
            <input type="file" id="editFeatureImage" accept="image/*" style="padding:8px;">
            <div id="editImagePreview" style="margin-bottom:12px;display:none;">
                <img id="editImageImg" src="" alt="Preview" style="max-width:100%;max-height:150px;border-radius:8px;border:1px solid #0f3460;">
                <button type="button" id="editImageRemove" style="display:block;margin-top:6px;background:none;border:none;color:#e94560;cursor:pointer;font-size:0.8rem;"><i class="fas fa-trash"></i> Hapus gambar</button>
            </div>
            <div class="modal-actions">
                <button class="btn btn-cancel" id="btnEditCancel"><i class="fas fa-times"></i> Batal</button>
                <button class="btn btn-save" id="btnEditSave"><i class="fas fa-floppy-disk"></i> Simpan</button>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Leaflet Draw JS -->
    <script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
    <!-- jQuery for AJAX -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Storage image URL base
        const storageImageUrl = '{{ asset("storage/images") }}';

        // Initialize Map
        const map = L.map('map', {
            center: [-7.566, 110.825], // Surakarta
            zoom: 13,
            zoomControl: true,
        });

        // Fly to kecamatan from URL params
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('lat') && urlParams.has('lng')) {
            const lat = parseFloat(urlParams.get('lat'));
            const lng = parseFloat(urlParams.get('lng'));
            const zoom = parseInt(urlParams.get('zoom')) || 15;
            const name = urlParams.get('name') || '';
            map.setView([lat, lng], zoom);
            if (name) setTimeout(function() { showToast('Area: ' + decodeURIComponent(name), 'info'); }, 500);
        }

        // Tile layers
        const osmTile = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        });
        const satelliteTile = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '&copy; Esri',
            maxZoom: 19,
        });
        osmTile.addTo(map);

        const baseMaps = { "OpenStreetMap": osmTile, "Satelit": satelliteTile };

        // Layer groups — tiap tipe punya layer sendiri untuk toggle overlay
        const pointsLayer = L.featureGroup().addTo(map);       // hanya Point
        const polylinesLayer = L.featureGroup().addTo(map);    // hanya LineString
        const polygonsLayer = L.featureGroup().addTo(map);     // hanya Polygon

        // Edit group (TIDAK ditambahkan ke map — hanya sebagai koleksi referensi untuk leaflet-draw)
        // Layers tetap dirender melalui pointsLayer / polylinesLayer / polygonsLayer masing-masing
        const editGroup = L.featureGroup();

        // Overlay control — tiap checkbox hanya memengaruhi tipe geometrinya sendiri
        const overlayMaps = {
            '<span style="color:#ff4757;"><i class="fas fa-map-marker-alt"></i> Titik Kejadian & Posko</span>': pointsLayer,
            '<span style="color:#1e90ff;"><i class="fas fa-water"></i> Sungai</span>': polylinesLayer,
            '<span style="color:#ffa502;"><i class="fas fa-draw-polygon"></i> Zona Bahaya Banjir</span>': polygonsLayer,
        };
        L.control.layers(baseMaps, overlayMaps, { position: 'topright', collapsed: false }).addTo(map);

        // Draw Control
        const drawControl = new L.Control.Draw({
            position: 'topleft',
            draw: {
                polyline: {
                    shapeOptions: { color: '#1e90ff', weight: 4, opacity: 0.9 },
                    icon: new L.DivIcon({ className: 'd-none' }),
                },
                polygon: {
                    allowIntersection: false,
                    drawError: { color: '#ff4757', message: 'Error!' },
                    shapeOptions: { color: '#ff6b6b', fillColor: '#ff4757', fillOpacity: 0.25, weight: 2 },
                },
                rectangle: {
                    shapeOptions: { color: '#ff6b6b', fillColor: '#ff4757', fillOpacity: 0.2, weight: 2 },
                },
                circle: {
                    shapeOptions: { color: '#ff6b6b', fillColor: '#ff4757', fillOpacity: 0.2, weight: 2 },
                },
                marker: {
                    icon: L.icon({
                        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                        iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                    }),
                },
                circlemarker: false,
            },
            edit: {
                featureGroup: editGroup,   // editGroup berisi SEMUA fitur → draw.edit bisa hapus/edit semua tipe
                remove: true,
                edit: { selectedPathOptions: { maintainColor: true, color: '#ffa502', weight: 5, dashArray: '6, 8' } },
            },
        });
        map.addControl(drawControl);

        // Sidebar toggle (minimize)
        var sidebarOpen = true;
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            var sidebar = document.querySelector('.sidebar');
            var icon = this.querySelector('i');
            if (sidebarOpen) {
                sidebar.style.width = '0';
                sidebar.style.overflow = 'hidden';
                sidebar.style.padding = '0';
                sidebar.style.border = 'none';
                icon.className = 'fas fa-angles-right';
                this.title = 'Tampilkan sidebar';
            } else {
                sidebar.style.width = '340px';
                sidebar.style.overflow = 'auto';
                sidebar.style.padding = '';
                sidebar.style.border = '';
                icon.className = 'fas fa-angles-left';
                this.title = 'Sembunyikan sidebar';
                map.invalidateSize();
            }
            sidebarOpen = !sidebarOpen;
        });

        // --- Modal Handling ---
        let pendingLayer = null;
        const modal = document.getElementById('saveModal');
        const inputName = document.getElementById('featureName');
        const inputDesc = document.getElementById('featureDesc');
        const inputImage = document.getElementById('featureImage');
        const modalType = document.getElementById('modalType');

        function showModal(layer, type) {
            pendingLayer = layer;
            inputName.value = type + ' ' + new Date().toLocaleTimeString();
            inputDesc.value = '';
            inputImage.value = '';
            modalType.textContent = 'Tipe: ' + type;
            modal.classList.add('active');
            inputName.focus();
            inputName.select();
        }

        function hideModal() {
            modal.classList.remove('active');
            if (pendingLayer) {
                map.removeLayer(pendingLayer);
                pendingLayer = null;
            }
        }

        document.getElementById('btnCancel').addEventListener('click', hideModal);
        document.getElementById('btnSave').addEventListener('click', function () {
            if (!pendingLayer) return;
            const name = inputName.value.trim();
            if (!name) {
                inputName.style.borderColor = '#e94560';
                inputName.focus();
                return;
            }
            inputName.style.borderColor = '#0f3460';

            const geoJson = pendingLayer.toGeoJSON();
            const type = geoJson.geometry.type;
            const coords = JSON.stringify(geoJson.geometry);
            const desc = inputDesc.value.trim();

            pendingLayer._featureName = name;
            pendingLayer._featureDesc = desc;

            // Use FormData for image upload
            const formData = new FormData();
            formData.append('name', name);
            formData.append('description', desc);
            formData.append('type', type);
            formData.append('geometry', coords);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            if (inputImage.files[0]) {
                formData.append('image', inputImage.files[0]);
            }

            saveFeature(formData, pendingLayer);
            modal.classList.remove('active');
            pendingLayer = null;
        });

        // Close modal on Escape/Enter
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) hideModal();
            if (e.key === 'Enter' && modal.classList.contains('active')) document.getElementById('btnSave').click();
        });

        // --- Event: Feature Created (Draw) ---
        map.on(L.Draw.Event.CREATED, function (e) {
            const layer = e.layer;
            editGroup.addLayer(layer);    // masuk edit group agar bisa di-edit/dihapus via toolbar
            const geoJson = layer.toGeoJSON();
            const type = geoJson.geometry.type;
            // Masukkan juga ke layer tipe masing-masing
            if (type === 'Point' || type === 'MultiPoint') pointsLayer.addLayer(layer);
            else if (type === 'LineString' || type === 'MultiLineString') polylinesLayer.addLayer(layer);
            else polygonsLayer.addLayer(layer);
            showModal(layer, type);
        });

        // --- Event: Feature Edited (move vertices, reshape) ---
        map.on(L.Draw.Event.EDITED, function (e) {
            e.layers.eachLayer(function (layer) {
                if (layer._featureId) {
                    const geoJson = layer.toGeoJSON();
                    const formData = new FormData();
                    formData.append('geometry', JSON.stringify(geoJson.geometry));
                    formData.append('type', geoJson.geometry.type);
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                    formData.append('_method', 'PUT');
                    updateFeature(layer._featureId, formData, geoJson.geometry.type);
                }
            });
        });

        // --- Event: Feature Deleted via Edit toolbar ---
        map.on(L.Draw.Event.DELETED, function (e) {
            e.layers.eachLayer(function (layer) {
                if (layer._featureId) {
                    deleteFeature(layer._featureId);
                }
            });
        });

        // --- Event: Feature Deleted via Draw toolbar (trash icon) ---
        map.on(L.Draw.Event.DELETESTART, function (e) {
            // Confirmation is built into the Draw delete handler
        });

        // --- CRUD Functions ---
        function showToast(msg, type) {
            var container = document.getElementById('toastContainer');
            var t = document.createElement('div');
            t.className = 'toast ' + (type || 'info');
            t.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'circle-check' : type === 'error' ? 'circle-exclamation' : 'circle-info') + '"></i> ' + msg;
            container.appendChild(t);
            setTimeout(function() { t.remove(); }, 3000);
        }

        function saveFeature(formData, layer) {
            fetch('/api/features', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: formData,
            })
            .then(r => r.json())
            .then(data => {
                layer._featureId = data.id;
                showToast('Fitur berhasil ditambahkan!', 'success');
                refreshAllLayers();
            })
            .catch(err => { showToast('Gagal menyimpan fitur.', 'error'); console.error(err); });
        }

        function updateFeature(id, formData, type) {
            formData.append('_method', 'PUT');
            var url = '/api/features/' + id;
            if (type) url += '?type=' + encodeURIComponent(type);
            fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: formData,
            })
            .then(() => { showToast('Fitur berhasil diperbarui!', 'success'); refreshAllLayers(); })
            .catch(err => { showToast('Gagal update fitur.', 'error'); console.error(err); });
        }

        function deleteFeature(id) {
            if (!confirm('Hapus fitur ini?')) return;
            fetch('/api/features/' + id, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            })
            .then(() => { showToast('Fitur berhasil dihapus.', 'info'); refreshAllLayers(); })
            .catch(err => { showToast('Gagal menghapus fitur.', 'error'); console.error(err); });
        }

        // --- Auto-Refresh (QGIS Sync) ---
        let isRefreshing = false;  // 🔒 Lock: cegah concurrent refresh

        // Marker icon (reusable)
        const pointIcon = L.icon({
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
        });

        // --- Helper: simple popup (view only, edit goes to modal) ---
        function makePopup(feature, type) {
            var icon = type === 'point' ? 'fa-map-pin' : (type === 'polyline' ? 'fa-route' : 'fa-draw-polygon');
            var color = type === 'point' ? '#ff4757' : (type === 'polyline' ? '#1e90ff' : '#ffa502');
            var bg = type === 'point' ? 'rgba(255,71,87,0.08)' : (type === 'polyline' ? 'rgba(30,144,255,0.08)' : 'rgba(255,165,2,0.08)');
            // Map to proper type for API
            var apiType = type === 'point' ? 'Point' : (type === 'polyline' ? 'LineString' : 'Polygon');
            var html = '<div style="min-width:240px;font-family:\'Segoe UI\',system-ui,sans-serif;color:#000;">' +
                '<div style="display:flex;align-items:flex-start;gap:10px;padding:2px 0 6px;">' +
                    '<div style="width:38px;height:38px;border-radius:10px;background:' + bg + ';display:flex;align-items:center;justify-content:center;flex-shrink:0;">' +
                        '<i class="fas ' + icon + '" style="color:' + color + ';font-size:1rem;"></i>' +
                    '</div>' +
                    '<div style="flex:1;">' +
                        '<div style="font-weight:700;font-size:0.92rem;color:#000;line-height:1.3;">' + (feature.properties.name || '') + '</div>' +
                        '<div style="font-size:0.72rem;color:#555;margin-top:2px;">' + type.charAt(0).toUpperCase() + type.slice(1) + '</div>' +
                    '</div>' +
                '</div>';
            if (feature.properties.description) {
                html += '<div style="font-size:0.8rem;color:#333;margin:6px 0;line-height:1.5;padding-left:48px;">' + feature.properties.description + '</div>';
            }
            if (feature.properties.image) {
                var imgUrl = feature.properties.image;
                if (!imgUrl.startsWith('http') && !imgUrl.startsWith('/')) imgUrl = storageImageUrl + '/' + imgUrl;
                html += '<div style="margin:6px 0;padding-left:48px;"><img src="' + imgUrl + '" alt="Foto" style="width:100%;max-height:150px;object-fit:cover;border-radius:8px;border:1px solid #21262d;"></div>';
            }
            html += '<div style="display:flex;align-items:center;justify-content:space-between;font-size:0.7rem;color:#555;padding:8px 0 6px 48px;border-top:1px solid rgba(0,0,0,0.08);margin-top:6px;">' +
                    '<span><i class="far fa-clock"></i> ' + (feature.properties.created_at || '') + '</span>' +
                '</div>' +
                '<div style="display:flex;gap:8px;padding:0 0 0 48px;">' +
                    '<button onclick="editFeature(' + feature.properties.id + ', \'' + apiType + '\')" style="flex:1;background:#ffa502;color:#000;padding:7px;border:none;border-radius:6px;cursor:pointer;font-weight:600;font-size:0.78rem;transition:all 0.2s;"><i class="fas fa-pen-to-square"></i> Edit</button>' +
                    '<button onclick="deleteFeature(' + feature.properties.id + ')" style="flex:1;background:rgba(255,71,87,0.12);color:#ff4757;padding:7px;border:1px solid rgba(255,71,87,0.2);border-radius:6px;cursor:pointer;font-weight:600;font-size:0.78rem;transition:all 0.2s;"><i class="fas fa-trash"></i> Hapus</button>' +
                '</div>' +
            '</div>';
            return html;
        }

        // --- Edit feature: buka modal ---
        function editFeature(id, type) {
            showEditModal(id, type);
        }

        // --- Edit Modal Handling ---
        function showEditModal(id, type) {
            var url = '/api/features/' + id;
            if (type) url += '?type=' + encodeURIComponent(type);
            fetch(url)
                .then(r => r.json())
                .then(feature => {
                    document.getElementById('editFeatureName').value = feature.name || '';
                    document.getElementById('editFeatureDesc').value = feature.description || '';
                    document.getElementById('editFeatureImage').value = '';
                    document.getElementById('editModalType').textContent = 'ID: ' + feature.id + ' | Tipe: ' + feature.type;

                    if (feature.image) {
                        document.getElementById('editImagePreview').style.display = 'block';
                        var imgUrl = feature.image.startsWith('http') || feature.image.startsWith('/')
                            ? feature.image : storageImageUrl + '/' + feature.image;
                        document.getElementById('editImageImg').src = imgUrl;
                    } else {
                        document.getElementById('editImagePreview').style.display = 'none';
                    }

                    document.getElementById('editModal').classList.add('active');
                    document.getElementById('editFeatureName').focus();
                    document.getElementById('editFeatureName').select();
                }).catch(err => console.error('Fetch error:', err));
        }

        document.getElementById('btnEditCancel').addEventListener('click', function() {
            document.getElementById('editModal').classList.remove('active');
        });

        var _editRemoveImage = false;
        document.getElementById('editImageRemove').addEventListener('click', function() {
            _editRemoveImage = true;
            document.getElementById('editImagePreview').style.display = 'none';
            document.getElementById('editImageImg').src = '';
            document.getElementById('editFeatureImage').value = '';
        });

        document.getElementById('editFeatureImage').addEventListener('change', function() {
            if (this.files[0]) {
                document.getElementById('editImagePreview').style.display = 'block';
                document.getElementById('editImageImg').src = URL.createObjectURL(this.files[0]);
                _editRemoveImage = false;
            }
        });

        document.getElementById('btnEditSave').addEventListener('click', function() {
            var name = document.getElementById('editFeatureName').value.trim();
            if (!name) { alert('Nama harus diisi!'); return; }

            var id = document.getElementById('editModalType').textContent.match(/\d+/)[0];
            var typeMatch = document.getElementById('editModalType').textContent.match(/Tipe:\s*(\w+)/);
            var type = typeMatch ? typeMatch[1] : null;
            var url = '/api/features/' + id;
            if (type) url += '?type=' + encodeURIComponent(type);

            var formData = new FormData();
            formData.append('name', name);
            formData.append('description', document.getElementById('editFeatureDesc').value.trim());
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            if (_editRemoveImage) {
                formData.append('image', '');
            } else if (document.getElementById('editFeatureImage').files[0]) {
                formData.append('image', document.getElementById('editFeatureImage').files[0]);
            }

            updateFeature(id, formData, type);
            document.getElementById('editModal').classList.remove('active');
            _editRemoveImage = false;
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') document.getElementById('editModal').classList.remove('active');
        });

        // --- Atomic Refresh: fetch semua → render sekaligus ---
        function refreshAllLayers() {
            if (isRefreshing) return;
            // Skip refresh kalau edit mode sedang aktif (biar nggak crash leaflet-draw)
            if (document.querySelector('.leaflet-draw-edit-edit.leaflet-draw-toolbar-button-enabled')) return;
            isRefreshing = true;

            $.when(
                $.getJSON("{{ route('geojson.points') }}"),
                $.getJSON("{{ route('geojson.polylines') }}"),
                $.getJSON("{{ route('geojson.polygons') }}")
            ).done(function(pointsData, polylinesData, polygonsData) {
                pointsLayer.clearLayers();
                polylinesLayer.clearLayers();
                polygonsLayer.clearLayers();
                editGroup.clearLayers();

                L.geoJSON(pointsData[0], {
                    pointToLayer: function(feature, latlng) { return L.marker(latlng, { icon: pointIcon }); },
                    onEachFeature: function(feature, layer) { layer.bindPopup(makePopup(feature, 'point')); layer._featureId = feature.properties.id; }
                }).eachLayer(function(l) { pointsLayer.addLayer(l); editGroup.addLayer(l); });

                L.geoJSON(polylinesData[0], {
                    style: { color: '#1e90ff', weight: 4, opacity: 0.9 },
                    onEachFeature: function(feature, layer) { layer.bindPopup(makePopup(feature, 'polyline')); layer._featureId = feature.properties.id; }
                }).eachLayer(function(l) { polylinesLayer.addLayer(l); editGroup.addLayer(l); });

                L.geoJSON(polygonsData[0], {
                    style: { color: '#ff6b6b', weight: 2, fillColor: '#ff4757', fillOpacity: 0.2 },
                    onEachFeature: function(feature, layer) { layer.bindPopup(makePopup(feature, 'polygon')); layer._featureId = feature.properties.id; }
                }).eachLayer(function(l) { polygonsLayer.addLayer(l); editGroup.addLayer(l); });

                // Update sidebar (renderSidebarFromGeoJSON must be in global scope)
                var total = pointsData[0].features.length + polylinesData[0].features.length + polygonsData[0].features.length;
                // Animasi angka berubah
                var countEl = document.getElementById('featureCount');
                var currentVal = parseInt(countEl.textContent) || 0;
                if (currentVal !== total) {
                    countEl.style.transform = 'scale(1.4)';
                    countEl.style.transition = 'transform 0.2s ease';
                    setTimeout(function(){ countEl.style.transform = 'scale(1)'; }, 200);
                }
                countEl.textContent = total;
                renderSidebarFromGeoJSON(pointsData[0], polylinesData[0], polygonsData[0]);

                isRefreshing = false;
            }).fail(function() { isRefreshing = false; });
        }

        // --- Render sidebar ---
        function renderSidebarFromGeoJSON(points, polylines, polygons) {
            const list = document.getElementById('featureList');
            list.innerHTML = '';

            const allFeatures = [
                ...points.features.map(f => ({ ...f.properties, type: 'Point', geometry: f.geometry })),
                ...polylines.features.map(f => ({ ...f.properties, type: 'LineString', geometry: f.geometry })),
                ...polygons.features.map(f => ({ ...f.properties, type: f.properties.type || 'Polygon', geometry: f.geometry })),
            ];

            if (allFeatures.length === 0) {
                list.innerHTML = '<div class="empty-state"><div class="icon"><i class="fas fa-map"></i></div><p>Belum ada fitur.</p><p style="font-size:0.8rem;margin-top:4px;">Gambar di peta untuk menambahkan!</p></div>';
                return;
            }

            allFeatures.forEach(f => {
                const div = document.createElement('div');
                div.className = 'feature-item';
                div.id = 'feature-' + f.id;
                div.setAttribute('data-type', f.type);
                div.innerHTML = `
                    <span class="type-badge type-${f.type}">${f.type}</span>
                    <button class="delete-btn edit-btn" title="Edit" onclick="event.stopPropagation(); editFeature(${f.id}, '${f.type}')" style="position:absolute;top:8px;right:36px;background:none;border:none;color:#d4a017;cursor:pointer;font-size:0.9rem;padding:2px 4px;border-radius:4px;"><i class="fas fa-pen-to-square"></i></button>
                    <button class="delete-btn" title="Hapus" onclick="event.stopPropagation(); deleteFeature(${f.id})"><i class="fas fa-times"></i></button>
                    <div class="name">${escapeHtml(f.name || '')}</div>
                    <div class="desc">${escapeHtml(f.description || '')}</div>
                `;
                div.addEventListener('click', function() {
                    if (f.type === 'Point') {
                        map.setView([f.geometry.coordinates[1], f.geometry.coordinates[0]], 17);
                    } else {
                        // Try to find layer and fit bounds
                        [pointsLayer, polylinesLayer, polygonsLayer].forEach(lg => {
                            lg.eachLayer(function(layer) {
                                if (layer.feature && layer.feature.properties.id == f.id) {
                                    try { map.fitBounds(layer.getBounds(), { padding: [50, 50] }); } catch(e) {}
                                }
                            });
                        });
                    }
                    document.querySelectorAll('.feature-item.active').forEach(el => el.classList.remove('active'));
                    div.classList.add('active');
                });
                list.appendChild(div);
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // --- Auto-Refresh dengan proteksi zoom ---
        let mapBusy = false;
        let refreshPending = false;

        // Deteksi ketika peta sedang berinteraksi (zoom/pan/popup)
        map.on('zoomstart movestart', function() { mapBusy = true; });
        map.on('popupopen', function() { mapBusy = true; });
        map.on('popupclose', function() { mapBusy = false; });

        // Setelah zoom/pan selesai, langsung refresh
        map.on('zoomend moveend', function() {
            mapBusy = false;
            if (refreshPending) {
                refreshPending = false;
                refreshAllLayers();
            }
        });

        // Auto-polling setiap 5 detik — tapi skip kalau sedang zoom/pan
        setInterval(function() {
            if (mapBusy) {
                refreshPending = true;   // Tunda, nanti di-refresh setelah zoom selesai
                return;
            }
            refreshAllLayers();
        }, 5000);

        // Initial load
        refreshAllLayers();
    </script>

<script>
function toggleTheme() {
    const html = document.documentElement;
    const isDark = html.getAttribute('data-theme') === 'dark';
    html.setAttribute('data-theme', isDark ? 'light' : 'dark');
    document.getElementById('themeIcon').className = isDark ? 'fas fa-sun' : 'fas fa-moon';
    localStorage.setItem('theme', isDark ? 'light' : 'dark');
}
(function() {
    const saved = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', saved);
    if (saved === 'light') document.getElementById('themeIcon').className = 'fas fa-sun';
})();
</script>
</body>
</html>

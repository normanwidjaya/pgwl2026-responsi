<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solo FloodTrack | Beranda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-deep: #0d1117;
            --bg-card: #161b22;
            --bg-elevated: #1c2333;
            --border: #21262d;
            --accent: #ff6b6b;
            --accent2: #ffa502;
            --danger: #ff4757;
            --warning: #ffa502;
            --info: #3742fa;
            --success: #2ed573;
            --text: #e6edf3;
            --text-dim: #8b949e;
        }
        [data-theme="light"] {
            --bg-deep: #f6f8fa;
            --bg-card: #ffffff;
            --bg-elevated: #f6f8fa;
            --border: #d0d7de;
            --text: #1f2328;
            --text-dim: #656d76;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-deep);
            color: var(--text);
            min-height: 100vh;
        }

        /* Top Alert Bar */
        .alert-bar {
            background: linear-gradient(90deg, #ff4757, #ff6b6b);
            text-align: center;
            padding: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }

        /* Navbar — menyatu dengan hero background */
        .navbar {
            background: transparent;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: absolute;
            top: 0; left: 0; right: 0;
            z-index: 100;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .navbar-brand .logos {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .navbar-brand .logo-placeholder {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 700;
        }
        .logo-bpbd { background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: #fff; }
        .logo-pemkot { background: linear-gradient(135deg, #2ed573, #1abc9c); color: #fff; }
        .navbar-brand .title { font-size: 1.1rem; font-weight: 700; color: #ff6b6b; }
        .navbar-brand .title small { display: block; font-size: 0.7rem; color: rgba(255,255,255,0.9); font-weight: 400; }
        .nav-links { display: flex; gap: 6px; }
        .nav-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.2s;
        }
        .nav-links a:hover { background: rgba(255,255,255,0.12); color: #fff; }
        .nav-links a.active { background: var(--accent); color: #fff; }

        /* Hero — dengan background image */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.55)), url('{{ asset("images/hero-bg.jpg") }}') center/cover no-repeat;
            padding: 140px 24px 100px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-content { position: relative; z-index: 1; }
        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 800;
            color: #ff6b6b;
            text-shadow: 0 4px 20px rgba(0,0,0,0.6);
            margin-bottom: 16px;
        }
        .hero .cta { display: inline-flex; gap: 14px; flex-wrap: wrap; justify-content: center; margin-top: 32px; }
        .btn {
            padding: 14px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-danger { background: var(--danger); color: #fff; box-shadow: 0 4px 15px rgba(255,71,87,0.3); }
        .btn-danger:hover { background: #ff3545; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,71,87,0.4); }
        .btn-outline { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.2); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); transform: translateY(-2px); }

        /* Carousel */
        .carousel-section {
            padding: 40px 24px;
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
            z-index: 5;
        }
        .carousel-section h2 { font-size: 1.3rem; margin-bottom: 4px; text-align:center; }
        .carousel-section .subtitle { color: var(--text-dim); text-align:center; margin-bottom: 20px; font-size:0.85rem; }
        .carousel {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            touch-action: pan-y;
            user-select: none;
            cursor: grab;
        }
        .carousel:active { cursor: grabbing; }
        .carousel-track {
            display: flex;
            transition: transform 0.45s cubic-bezier(0.25,0.1,0.25,1);
        }
        .carousel-slide {
            min-width: 100%;
            position: relative;
        }
        .carousel-slide img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            display: block;
        }
        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.45);
            color: #fff;
            border: none;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 10;
        }
        .carousel-nav:hover { background: rgba(255,107,107,0.7); }
        .carousel-nav.prev { left: 12px; }
        .carousel-nav.next { right: 12px; }
        .carousel-dots {
            position: absolute;
            bottom: 14px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 10;
        }
        .carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            padding: 0;
        }
        .carousel-dot.active { background: var(--accent); width: 28px; border-radius: 5px; }
        .carousel-caption {
            position: absolute;
            bottom: 50px;
            left: 0; right: 0;
            text-align: center;
            color: #fff;
            text-shadow: 0 2px 8px rgba(0,0,0,0.6);
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            padding: 0 24px;
            max-width: 1100px;
            margin: -40px auto 0;
            position: relative;
            z-index: 10;
        }
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 26px 22px;
            text-align: center;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
        }
        .stat-card.danger::after { background: var(--danger); }
        .stat-card.warning::after { background: var(--warning); }
        .stat-card.info::after { background: var(--info); }
        .stat-card.success::after { background: var(--success); }
        .stat-card:hover { transform: translateY(-6px); border-color: rgba(255,255,255,0.15); box-shadow: 0 12px 30px rgba(0,0,0,0.3); }
        .stat-card .icon { font-size: 2.2rem; margin-bottom: 10px; }
        .stat-card .number { font-size: 2.2rem; font-weight: 800; }
        .stat-card.danger .number { color: var(--danger); }
        .stat-card.warning .number { color: var(--warning); }
        .stat-card.info .number { color: var(--info); }
        .stat-card.success .number { color: var(--success); }
        .stat-card .label { color: var(--text-dim); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1.5px; margin-top: 4px; }

        /* Contents */
        .section { padding: 60px 24px; max-width: 1100px; margin: 0 auto; }
        .section h2 { font-size: 1.6rem; margin-bottom: 8px; }
        .section .subtitle { color: var(--text-dim); margin-bottom: 36px; }

        /* KPI Grid */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 18px;
            margin-bottom: 50px;
        }
        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }
        .kpi-card:hover { border-color: var(--accent); transform: translateY(-3px); box-shadow: 0 8px 25px rgba(255,107,107,0.12); }
        .kpi-card h4 { font-size: 0.85rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; display:flex;align-items:center;justify-content:space-between; }
        .kpi-card .view-map { font-size:0.7rem;color:var(--accent);opacity:0;transition:opacity 0.2s; }
        .kpi-card:hover .view-map { opacity:1; }
        .kpi-bar {
            height: 10px;
            border-radius: 5px;
            background: var(--bg-deep);
            overflow: hidden;
            margin-top: 8px;
        }
        .kpi-fill { height: 100%; border-radius: 5px; transition: width 1s ease; }
        .kpi-fill.red { background: var(--danger); }
        .kpi-fill.orange { background: var(--warning); }
        .kpi-fill.blue { background: var(--info); }
        .kpi-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .kpi-row .val { font-weight: 700; }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 18px;
        }
        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 26px 20px;
            transition: all 0.3s;
        }
        .feature-card:hover { border-color: rgba(255,255,255,0.15); transform: translateY(-3px); }
        .feature-card .f-icon { font-size: 2.2rem; margin-bottom: 14px; }
        .feature-card h3 { font-size: 1rem; margin-bottom: 6px; }
        .feature-card p { color: var(--text-dim); font-size: 0.85rem; line-height: 1.6; }

        /* Reference Map Section */
        .reference-map-section {
            padding: 60px 24px;
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.7)), url('{{ asset("images/ref-bg.jpg") }}') center/cover no-repeat fixed;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .reference-map-container h2 {
            color: #fff;
            text-shadow: 0 2px 8px rgba(0,0,0,0.5);
        }
        .reference-map-container .ref-subtitle { color: #fff; font-size:0.9rem; text-shadow:0 2px 4px rgba(0,0,0,0.4); margin-bottom: 30px; }
        .reference-map-container {
            max-width: 1100px;
            margin: 0 auto;
            text-align: center;
        }
        .reference-map-container h2 {
            font-size: 1.6rem;
            margin-bottom: 6px;
            color: var(--accent);
        }
        .reference-map-card {
            background: var(--bg-card);
            border: 2px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0,0,0,0.4);
        }
        .reference-map-card .map-header {
            background: var(--bg-elevated);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 10px;
        }
        .reference-map-card .map-header .map-title {
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--text);
        }
        .reference-map-card .map-header .map-badge {
            background: rgba(255,71,87,0.15);
            color: var(--accent);
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .reference-map-card img {
            width: 100%;
            height: auto;
            display: block;
            border-bottom: 1px solid var(--border);
        }
        .reference-map-card .map-footer {
            padding: 12px 20px;
            display: flex;
            justify-content: center;
            gap: 24px;
            flex-wrap: wrap;
            font-size: 0.75rem;
            color: var(--text-dim);
        }
        .reference-map-card .map-footer span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        footer {
            text-align: center;
            padding: 28px;
            color: var(--text-dim);
            font-size: 0.8rem;
            border-top: 1px solid var(--border);
            background: var(--bg-elevated);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate { animation: fadeInUp 0.6s ease forwards; }

        /* Light mode navbar overrides — home navbar transparan di atas hero */
        [data-theme="light"] .navbar { background:rgba(255,255,255,0.92);backdrop-filter:blur(12px); }
        [data-theme="light"] .nav-links a { color:var(--text-dim); }
        [data-theme="light"] .nav-links a:hover { background:rgba(0,0,0,0.06);color:#1f2328; }
        [data-theme="light"] .nav-links a.active { background:var(--accent);color:#fff; }
        [data-theme="light"] .home-pill { background:rgba(0,0,0,0.04)!important;border-color:rgba(0,0,0,0.15)!important; }
        [data-theme="light"] .home-pill:hover { background:rgba(255,107,107,0.06)!important;border-color:rgba(255,107,107,0.3)!important; }
        [data-theme="light"] .home-username { color:#1f2328!important; }
        [data-theme="light"] .home-jabatan { color:#656d76!important; }
        [data-theme="light"] .home-chevron { color:rgba(0,0,0,0.3)!important; }
        [data-theme="light"] .home-avatar-placeholder { background:rgba(0,0,0,0.06)!important;color:rgba(0,0,0,0.4)!important; }
        [data-theme="light"] .home-theme-btn { background:rgba(0,0,0,0.05)!important;border-color:rgba(0,0,0,0.15)!important;color:#656d76!important; }
        [data-theme="light"] .home-logout { background:rgba(0,0,0,0.05)!important;border-color:rgba(0,0,0,0.15)!important;color:#656d76!important; }
        [data-theme="light"] .home-login { color:#656d76!important;border-color:rgba(0,0,0,0.2)!important; }
        [data-theme="light"] .navbar-brand .title small { color:#656d76!important; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-brand">
            <div class="logos">
                <div class="logo-placeholder logo-bpbd" style="background:linear-gradient(135deg,#1e90ff,#00bcd4);font-size:1.5rem;"><i class="fas fa-water"></i></div>
                <div class="logo-placeholder logo-pemkot" style="background:linear-gradient(135deg,#ff6b6b,#ff4757);"><i class="fas fa-house-flood-water"></i></div>
            </div>
            <div class="title">
                Solo FloodTrack
                <small>BPBD Kota Surakarta • Pemkot Surakarta</small>
            </div>
        </div>
        <div class="nav-links">
            <a href="{{ route('home') }}" class="active"><i class="fas fa-house"></i> Beranda</a>
            <a href="{{ route('peta') }}"><i class="fas fa-map"></i> Peta</a>
            <a href="{{ route('tabel') }}"><i class="fas fa-table"></i> Data</a>
            <button onclick="toggleTheme()" style="padding:6px 12px;border-radius:6px;cursor:pointer;font-size:0.82rem;" class="home-theme-btn">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            @auth
                <a href="{{ route('profile') }}" style="display:flex;align-items:center;gap:8px;padding:5px 14px;border-radius:20px;text-decoration:none;transition:all 0.2s;" class="home-pill" onmouseover="this.style.borderColor='rgba(255,107,107,0.5)';this.style.background='rgba(255,107,107,0.1)';" onmouseout="this.style.borderColor='';this.style.background='';">
                    <div style="width:30px;height:30px;border-radius:50%;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;" class="home-avatar-placeholder">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <i class="fas fa-user" style="font-size:0.8rem;"></i>
                        @endif
                    </div>
                    <div style="line-height:1.2;">
                        <div class="home-username" style="font-size:0.78rem;font-weight:600;">{{ Auth::user()->username ?? Auth::user()->name }}</div>
                        @if(Auth::user()->jabatan)
                            <div class="home-jabatan" style="font-size:0.65rem;">{{ Auth::user()->jabatan }}</div>
                        @endif
                    </div>
                    <i class="fas fa-chevron-down home-chevron" style="font-size:0.55rem;"></i>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="padding:6px 12px;border-radius:6px;cursor:pointer;font-size:0.82rem;" class="home-logout"><i class="fas fa-right-from-bracket"></i></button>
                </form>
            @else
                <a href="{{ route('login') }}" style="text-decoration:none;font-size:0.82rem;padding:6px 14px;border-radius:6px;" class="home-login">Login</a>
            @endauth
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Solo FloodTrack</h1>
            <p style="color:rgba(255,255,255,0.85);font-size:1rem;max-width:650px;margin:8px auto 0;text-shadow:0 2px 6px rgba(0,0,0,0.5);">WebGIS Monitoring Titik Genangan dan Risiko Banjir Kota Surakarta</p>
            <div class="cta">
                <a href="{{ route('peta') }}" class="btn btn-danger"><i class="fas fa-map"></i> Analisis Risiko</a>
                <a href="{{ route('tabel') }}" class="btn btn-outline"><i class="fas fa-clipboard-list"></i> Data Kejadian</a>
            </div>
        </div>
    </section>

    <!-- Carousel -->
    <section class="carousel-section animate">
        <div class="carousel" id="carousel">
            <div class="carousel-track" id="carouselTrack">
                <div class="carousel-slide">
                    <img src="{{ asset('images/slide1.png') }}" alt="Dokumentasi 1" draggable="false">
                </div>
                <div class="carousel-slide">
                    <img src="{{ asset('images/slide2.jpg') }}" alt="Dokumentasi 2" draggable="false">
                </div>
                <div class="carousel-slide">
                    <img src="{{ asset('images/slide3.jpg') }}" alt="Dokumentasi 3" draggable="false">
                </div>
            </div>
            <button class="carousel-nav prev" onclick="moveSlide(-1)"><i class="fas fa-chevron-left"></i></button>
            <button class="carousel-nav next" onclick="moveSlide(1)"><i class="fas fa-chevron-right"></i></button>
            <div class="carousel-dots" id="carouselDots"></div>
        </div>
    </section>

    <div class="stats animate">
        <div class="stat-card danger">
            <div class="icon"><i class="fas fa-water"></i></div>
            <div class="number">{{ number_format(2983, 0, ',', '.') }}</div>
            <div class="label">Total Area Bahaya (Ha)</div>
        </div>
        <div class="stat-card warning">
            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="number">{{ $points_count }}</div>
            <div class="label">Titik Kejadian</div>
        </div>
        <div class="stat-card info">
            <div class="icon"><i class="fas fa-building"></i></div>
            <div class="number">5</div>
            <div class="label">Kecamatan Terdampak</div>
        </div>
        <div class="stat-card success">
            <div class="icon"><i class="fas fa-layer-group"></i></div>
            <div class="number">{{ $total_count }}</div>
            <div class="label">Total Data Geospasial</div>
        </div>
    </div>

    <section class="section">
        <h2><i class="fas fa-chart-bar"></i> Analisis Risiko Per Kecamatan</h2>
        <p class="subtitle">Data luas area bahaya banjir berdasarkan BNPB InaRISK 2024</p>
        <div class="kpi-grid">
            @php $kecData = [
                ['name' => 'Banjarsari', 'ha' => 1183, 'color' => 'red', 'pct' => 100, 'lat' => -7.542, 'lng' => 110.818],
                ['name' => 'Laweyan',    'ha' => 624,  'color' => 'orange', 'pct' => 53, 'lat' => -7.565, 'lng' => 110.790],
                ['name' => 'Pasar Kliwon','ha' => 457,  'color' => 'orange', 'pct' => 39, 'lat' => -7.578, 'lng' => 110.838],
                ['name' => 'Jebres',     'ha' => 439,  'color' => 'orange', 'pct' => 37, 'lat' => -7.560, 'lng' => 110.845],
                ['name' => 'Serengan',   'ha' => 280,  'color' => 'blue',   'pct' => 24, 'lat' => -7.580, 'lng' => 110.818],
                ['name' => 'Sungai Beng. Solo', 'ha' => 13, 'color' => 'info', 'pct' => 100, 'lat' => -7.566, 'lng' => 110.838, 'isRiver' => true],
            ]; @endphp
            @foreach($kecData as $kec)
            <div class="kpi-card" onclick="window.location='{{ route('peta') }}?lat={{ $kec['lat'] }}&lng={{ $kec['lng'] }}&zoom={{ isset($kec['isRiver']) ? '14' : '15' }}&name={{ urlencode($kec['name']) }}'" title="Klik untuk lihat di peta">
                <h4>
                    @if(isset($kec['isRiver']))
                        <i class="fas fa-water"></i> {{ $kec['name'] }}
                    @else
                        <i class="fas fa-location-dot"></i> Kec. {{ $kec['name'] }}
                    @endif
                    <span class="view-map"><i class="fas fa-arrow-up-right-from-square"></i> Lihat peta</span>
                </h4>
                <div class="kpi-row">
                    <span>{{ isset($kec['isRiver']) ? 'Panjang Sungai' : 'Area Bahaya' }}</span>
                    <span class="val" style="color: var(--{{ $kec['color'] == 'red' ? 'danger' : ($kec['color'] == 'orange' ? 'warning' : 'info') }})">{{ $kec['ha'] }} {{ isset($kec['isRiver']) ? 'km' : 'Ha' }}</span>
                </div>
                <div class="kpi-bar"><div class="kpi-fill {{ $kec['color'] }}" style="width: {{ $kec['pct'] }}%"></div></div>
                <div class="kpi-row" style="margin-top:8px;">
                    <span>{{ isset($kec['isRiver']) ? 'Kategori' : 'Tingkat Risiko' }}</span>
                    <span class="val" style="color: var(--{{ $kec['color'] == 'red' ? 'danger' : ($kec['color'] == 'orange' ? 'warning' : 'info') }})">
                        @if(isset($kec['isRiver']))
                            <i class="fas fa-circle" style="color:#3742fa;"></i> SUMBER BANJIR
                        @else
                            {!! $kec['color'] == 'red' ? '<i class="fas fa-circle" style="color:#ff4757;"></i> TINGGI' : ($kec['color'] == 'orange' ? '<i class="fas fa-circle" style="color:#ffa502;"></i> SEDANG' : '<i class="fas fa-circle" style="color:#3742fa;"></i> RENDAH') !!}
                        @endif
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Peta Referensi BPBD -->
    <section class="reference-map-section">
        <div class="reference-map-container">
            <h2><i class="fas fa-map"></i> Peta Referensi</h2>
            <p class="ref-subtitle">Peta Sebaran Kejadian Bencana Banjir Kota Surakarta Tahun 2024-2025</p>
            <div class="reference-map-card">
                <div class="map-header">
                    <span class="map-badge"><i class="fas fa-calendar"></i> 2024-2025</span>
                </div>
                <img src="{{ asset('images/peta-bpbd-surakarta.png') }}" alt="Peta Sebaran Kejadian Bencana Banjir Kota Surakarta 2024-2025">
                <div class="map-footer">
                    <span><i class="fas fa-ruler"></i> Skala 1:20.000</span>
                    <span><i class="fas fa-globe"></i> Proyeksi: UTM WGS 1984</span>
                    <span><i class="fas fa-satellite-dish"></i> Sumber: BPBD Kota Surakarta & UGM</span>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <span><i class="fas fa-shield-haltered"></i> BPBD Kota Surakarta</span>
        <span><i class="fas fa-landmark"></i> Pemerintah Kota Surakarta</span>
        <span><i class="fas fa-satellite-dish"></i> BNPB InaRISK 2024</span>
        <span>&copy; {{ date('Y') }} Solo FloodTrack WebGIS</span>
    </footer>

<script>
// Carousel
let currentSlide = 0, totalSlides = 3, autoPlay, startX, isDragging;
const track = document.getElementById('carouselTrack');
const dotsContainer = document.getElementById('carouselDots');

for (let i = 0; i < totalSlides; i++) {
    const dot = document.createElement('button');
    dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
    dot.onclick = () => goToSlide(i);
    dotsContainer.appendChild(dot);
}
function updateSlide() {
    track.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
    document.querySelectorAll('.carousel-dot').forEach((d, i) => d.classList.toggle('active', i === currentSlide));
}
function moveSlide(dir) { currentSlide = (currentSlide + dir + totalSlides) % totalSlides; updateSlide(); resetAutoPlay(); }
function goToSlide(i) { currentSlide = i; updateSlide(); resetAutoPlay(); }
function resetAutoPlay() { clearInterval(autoPlay); autoPlay = setInterval(() => moveSlide(1), 5000); }

const c = document.getElementById('carousel');
c.addEventListener('mousedown', e => { startX = e.clientX; isDragging = true; });
c.addEventListener('mouseup', e => { if (!isDragging) return; isDragging = false; const d = startX - e.clientX; if (Math.abs(d) > 60) moveSlide(d > 0 ? 1 : -1); });
c.addEventListener('mouseleave', () => isDragging = false);
c.addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
c.addEventListener('touchend', e => { const d = startX - e.changedTouches[0].clientX; if (Math.abs(d) > 40) moveSlide(d > 0 ? 1 : -1); });
autoPlay = setInterval(() => moveSlide(1), 5000);

// Theme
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
</script></body>
</html>


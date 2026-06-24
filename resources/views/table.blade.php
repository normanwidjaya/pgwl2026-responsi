<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solo FloodTrack | Data Bencana</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #0d1117;
            color: #e6edf3;
            min-height: 100vh;
        }
        [data-theme="light"] body { background:#f6f8fa;color:#1f2328; }
        [data-theme="light"] .navbar { background:#fff!important;border-color:#d0d7de; }
        [data-theme="light"] .navbar h1 { color:#d63031!important; }
        [data-theme="light"] .section-card { background:#fff;border-color:#d0d7de; }
        [data-theme="light"] table.dataTable thead th { background:#f6f8fa;color:#1f2328; }
        [data-theme="light"] table.dataTable tbody td { color:#1f2328;border-color:#d0d7de; }
        [data-theme="light"] .navbar a { color:#656d76!important; }
        [data-theme="light"] .navbar a.active { color:#ff6b6b!important;background:rgba(255,107,107,0.08); }
        [data-theme="light"] .navbar h1 { color:#d63031!important; }
        [data-theme="light"] .nav-pill { background:rgba(0,0,0,0.04)!important;border-color:#d0d7de!important; }
        [data-theme="light"] .nav-pill:hover { background:rgba(255,107,107,0.06)!important;border-color:rgba(255,107,107,0.3)!important; }
        [data-theme="light"] .nav-username { color:#1f2328!important; }
        [data-theme="light"] .nav-theme-btn { color:#656d76!important;border-color:#d0d7de!important; }
        [data-theme="light"] .nav-avatar-placeholder { background:rgba(0,0,0,0.06)!important;color:rgba(0,0,0,0.4)!important; }
        [data-theme="light"] .nav-logout { color:#656d76!important;border-color:#d0d7de!important; }
        [data-theme="light"] .footer { color:#656d76!important;border-color:#d0d7de!important; }
        [data-theme="light"] .dataTables_wrapper { color:#1f2328!important; }
        [data-theme="light"] .dataTables_filter input { background:#fff!important;border-color:#d0d7de!important;color:#1f2328!important; }
        [data-theme="light"] .dataTables_length select { background:#fff!important;border-color:#d0d7de!important;color:#1f2328!important; }
        [data-theme="light"] .dataTables_info { color:#656d76!important; }
        [data-theme="light"] .dataTables_paginate .paginate_button { background:#fff!important;color:#656d76!important;border-color:#d0d7de!important; }
        [data-theme="light"] .dataTables_paginate .paginate_button.current { background:#d63031!important;color:#fff!important; }

        .navbar {
            background: linear-gradient(135deg, #16213e, #0f3460);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 20px rgba(233, 69, 96, 0.15);
        }
        .navbar h1 { color: #e94560; font-size: 1.3rem; }
        .navbar .nav-links { display: flex; gap: 16px; }
        .navbar a {
            color: #aaa;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .navbar a:hover, .navbar a.active { color: #e94560; background: rgba(233,69,96,0.1); }

        .container { max-width: 1200px; margin: 0 auto; padding: 30px 24px; }

        .section-card {
            background: #16213e;
            border: 1px solid #0f3460;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .section-card h3 {
            color: #e94560;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-card .badge {
            background: #0f3460;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 0.75rem;
            color: #aaa;
        }

        table.dataTable {
            width: 100% !important;
            border-collapse: collapse;
            color: #eaeaea;
        }
        table.dataTable thead th {
            background: #0f3460;
            color: #eaeaea;
            padding: 12px;
            border-bottom: 2px solid #e94560;
        }
        table.dataTable tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #0f3460;
        }
        table.dataTable tbody tr:hover { background: rgba(233,69,96,0.05); }

        .table-img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .type-badge {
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

        .dataTables_wrapper { color: #eaeaea; }
        .dataTables_filter input {
            background: #1a1a2e;
            border: 1px solid #0f3460;
            color: #eaeaea;
            padding: 6px 12px;
            border-radius: 4px;
        }
        .dataTables_length select {
            background: #1a1a2e;
            border: 1px solid #0f3460;
            color: #eaeaea;
            padding: 4px;
            border-radius: 4px;
        }
        .dataTables_info { color: #888; }
        .dataTables_paginate .paginate_button {
            background: #1a1a2e;
            color: #aaa !important;
            border: 1px solid #0f3460;
            border-radius: 4px;
            margin: 0 2px;
        }
        .dataTables_paginate .paginate_button.current {
            background: #e94560 !important;
            color: #fff !important;
            border-color: #e94560;
        }

        /* Navbar dark defaults */
        .nav-pill { background:rgba(255,255,255,0.06);border:1px solid #30363d; }
        .nav-username { color:#e6edf3; }
        .nav-avatar-placeholder { background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.5); }
        .nav-theme-btn { color:#aaa;border:1px solid #30363d; }
        .nav-logout { color:#aaa;border:1px solid #30363d; }

        footer {
            text-align: center;
            padding: 20px;
            color: #555;
            font-size: 0.85rem;
            border-top: 1px solid #0f3460;
        }
        [data-theme="light"] footer { color:#656d76;border-color:#d0d7de; }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1><i class="fas fa-table"></i> Tabel Data Geospasial</h1>
        <div class="nav-links">
            <a href="{{ route('home') }}"><i class="fas fa-house"></i> Beranda</a>
            <a href="{{ route('peta') }}"><i class="fas fa-map"></i> Peta</a>
            <a href="{{ route('tabel') }}" class="active"><i class="fas fa-table"></i> Data</a>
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
                <a href="{{ route('login') }}" style="color:#aaa;text-decoration:none;font-size:0.78rem;padding:4px 10px;border:1px solid #30363d;border-radius:6px;">Login</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        <!-- Points Table -->
        <div class="section-card">
            <h3 style="color:#ff4757;"><i class="fas fa-map-marker-alt"></i> Points <span class="badge">{{ $points->count() }} data</span></h3>
            <div class="table-responsive">
                <table class="display" id="pointsTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Koordinat</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($points as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $p->name }}</strong></td>
                            <td>{{ $p->description }}</td>
                            <td>
                                @if ($p->image)
                                    <img src="{{ asset('storage/images/' . $p->image) }}" class="table-img" alt="Foto">
                                @endif
                            </td>
                            <td><code style="font-size:0.75rem;">{{ is_array($p->geometry) ? json_encode($p->geometry) : $p->geometry }}</code></td>
                            <td style="font-size:0.8rem;">{{ $p->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Polylines Table -->
        <div class="section-card">
            <h3 style="color:#1e90ff;"><i class="fas fa-route"></i> Polylines <span class="badge">{{ $polylines->count() }} data</span></h3>
            <div class="table-responsive">
                <table class="display" id="polylinesTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Koordinat</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($polylines as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $p->name }}</strong></td>
                            <td>{{ $p->description }}</td>
                            <td>
                                @if ($p->image)
                                    <img src="{{ asset('storage/images/' . $p->image) }}" class="table-img" alt="Foto">
                                @endif
                            </td>
                            <td><code style="font-size:0.75rem;">{{ \Illuminate\Support\Str::limit(is_array($p->geometry) ? json_encode($p->geometry) : $p->geometry, 80) }}</code></td>
                            <td style="font-size:0.8rem;">{{ $p->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Polygons Table -->
        <div class="section-card">
            <h3 style="color:#ffa502;"><i class="fas fa-draw-polygon"></i> Polygons <span class="badge">{{ $polygons->count() }} data</span></h3>
            <div class="table-responsive">
                <table class="display" id="polygonsTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($polygons as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $p->name }}</strong></td>
                            <td>{{ $p->description }}</td>
                            <td>
                                @if ($p->image)
                                    <img src="{{ asset('storage/images/' . $p->image) }}" class="table-img" alt="Foto">
                                @endif
                            </td>
                            <td style="font-size:0.8rem;">{{ $p->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer style="text-align:center;padding:24px;color:#8b949e;font-size:0.8rem;border-top:1px solid #21262d;background:#1c2333;display:flex;justify-content:center;align-items:center;gap:20px;flex-wrap:wrap;">
        <span><i class="fas fa-shield-haltered"></i> BPBD Kota Surakarta</span>
        <span><i class="fas fa-landmark"></i> Pemerintah Kota Surakarta</span>
        <span><i class="fas fa-satellite-dish"></i> BNPB InaRISK 2024</span>
        <span>&copy; {{ date('Y') }} Solo FloodTrack WebGIS</span>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
    <script>
        $(document).ready(function() {
            $('#pointsTable').DataTable({
                responsive: true,
                pageLength: 10,
                language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data" }
            });
            $('#polylinesTable').DataTable({
                responsive: true,
                pageLength: 10,
                language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data" }
            });
            $('#polygonsTable').DataTable({
                responsive: true,
                pageLength: 10,
                language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data" }
            });
        });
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

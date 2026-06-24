<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Solo FloodTrack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --bg:#0d1117;--bg-card:#161b22;--border:#21262d;--text:#e6edf3;--text-dim:#8b949e;--accent:#ff6b6b;--input-bg:#0d1117; }
        [data-theme="light"] { --bg:#f6f8fa;--bg-card:#fff;--border:#d0d7de;--text:#1f2328;--text-dim:#656d76;--input-bg:#fff; }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'Segoe UI',system-ui,sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center; }
        .auth-card { background:var(--bg-card);border:1px solid var(--border);border-radius:16px;padding:40px 36px;width:420px;max-width:90vw;box-shadow:0 8px 30px rgba(0,0,0,0.3); }
        .auth-card h2 { font-size:1.5rem;margin-bottom:4px;display:flex;align-items:center;gap:10px; }
        .auth-card h2 i { color:var(--accent); }
        .auth-card .sub { color:var(--text-dim);font-size:0.85rem;margin-bottom:24px; }
        .auth-card label { display:block;font-size:0.82rem;font-weight:600;margin-bottom:4px;color:var(--text); }
        .auth-card input { width:100%;padding:12px;background:var(--input-bg);border:1px solid var(--border);border-radius:8px;color:var(--text);font-size:0.9rem;margin-bottom:16px;outline:none;transition:border-color 0.2s; }
        .auth-card input:focus { border-color:var(--accent); }
        .auth-card .btn { width:100%;padding:12px;background:var(--accent);color:#fff;border:none;border-radius:8px;font-weight:700;font-size:0.95rem;cursor:pointer;transition:all 0.2s; }
        .auth-card .btn:hover { opacity:0.9; }
        .auth-card .links { text-align:center;margin-top:16px;font-size:0.85rem;color:var(--text-dim); }
        .auth-card .links a { color:var(--accent);text-decoration:none;font-weight:600; }
        .auth-card .links a:hover { text-decoration:underline; }
        .error { color:#ff4757;font-size:0.8rem;margin-bottom:12px;background:rgba(255,71,87,0.1);padding:8px 12px;border-radius:6px; }
        .error li { list-style:none; }
        .home-link { display:block;text-align:center;margin-top:12px; }
        .home-link a { color:var(--text-dim);text-decoration:none;font-size:0.85rem; }
        .theme-toggle { position:fixed;top:16px;right:20px;background:var(--bg-card);border:1px solid var(--border);color:var(--text);padding:8px 14px;border-radius:20px;cursor:pointer;font-size:0.82rem;display:flex;align-items:center;gap:6px; }
    </style>
</head>
<body>
    <button class="theme-toggle" onclick="toggleTheme()">
        <i class="fas fa-moon" id="themeIcon"></i>
        <span id="themeLabel">Dark</span>
    </button>

    <div class="auth-card">
        <div style="text-align:center;margin-bottom:8px;">
            <span style="display:inline-flex;gap:6px;">
                <span style="width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,#1e90ff,#00bcd4);display:inline-flex;align-items:center;justify-content:center;font-size:1.3rem;"><i class="fas fa-water"></i></span>
                <span style="width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,#ff6b6b,#ff4757);display:inline-flex;align-items:center;justify-content:center;font-size:1.3rem;"><i class="fas fa-house-flood-water"></i></span>
            </span>
        </div>
        <h2><i class="fas fa-user-plus"></i> Daftar Akun</h2>
        <p class="sub">Bergabung dengan <span style="color:#ff6b6b;font-weight:700;">Solo FloodTrack</span> WebGIS</p>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $e)
                    <li><i class="fas fa-circle-exclamation"></i> {{ $e }}</li>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Nama Anda" required autofocus>

            <label for="username">Username (opsional)</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="Nama panggilan unik">

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" required>

            <label for="phone">No. Telepon (opsional)</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">

            <label for="jabatan">Jabatan (opsional)</label>
            <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Staf BPBD, Relawan">

            <label for="instansi">Instansi (opsional)</label>
            <input type="text" name="instansi" id="instansi" value="{{ old('instansi') }}" placeholder="Contoh: BPBD Kota Surakarta">

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" required>
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" required>
            <button type="submit" class="btn"><i class="fas fa-user-plus"></i> Daftar</button>
        </form>

        <div class="links">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>
        <div class="home-link">
            <a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const isDark = html.getAttribute('data-theme') === 'dark';
            html.setAttribute('data-theme', isDark ? 'light' : 'dark');
            document.getElementById('themeIcon').className = isDark ? 'fas fa-sun' : 'fas fa-moon';
            document.getElementById('themeLabel').textContent = isDark ? 'Light' : 'Dark';
            localStorage.setItem('theme', isDark ? 'light' : 'dark');
        }
        (function() {
            const saved = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
            if (saved === 'light') {
                document.getElementById('themeIcon').className = 'fas fa-sun';
                document.getElementById('themeLabel').textContent = 'Light';
            }
        })();
    </script>
</body>
</html>

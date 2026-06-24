<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Profil - Solo FloodTrack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --bg:#0d1117;--bg-card:#161b22;--border:#21262d;--text:#e6edf3;--text-dim:#8b949e;--accent:#ff6b6b;--input-bg:#0d1117;--success:#2ed573;--nav-bg:#161b22;--nav-link:#8b949e; }
        [data-theme="light"] { --bg:#f6f8fa;--bg-card:#fff;--border:#d0d7de;--text:#1f2328;--text-dim:#656d76;--input-bg:#fff;--nav-bg:#fff;--nav-link:#656d76; }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'Segoe UI',system-ui,sans-serif;background:var(--bg);color:var(--text);min-height:100vh; }

        .navbar {
            background: var(--nav-bg); border-bottom: 1px solid var(--border);
            padding: 10px 20px; display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 15px rgba(0,0,0,0.3);
        }
        .navbar-brand { display:flex;align-items:center;gap:10px; }
        .navbar-brand .logo-icon {
            width:36px;height:36px;border-radius:8px;
            background:linear-gradient(135deg,#1e90ff,#00bcd4);
            display:flex;align-items:center;justify-content:center;font-size:1.1rem;
        }
        .navbar h1 { font-size:1.1rem;font-weight:700;color:var(--accent); }
        .navbar h1 small { display:block;font-size:0.65rem;color:var(--text-dim);font-weight:400; }
        .nav-links { display:flex;gap:6px;align-items:center; }
        .nav-links a, .nav-links button {
            color:var(--nav-link);text-decoration:none;padding:8px 14px;border-radius:8px;
            font-weight:600;font-size:0.85rem;transition:all 0.2s;background:none;border:none;cursor:pointer;
        }
        .nav-links a:hover, .nav-links button:hover { color:var(--accent);background:rgba(255,107,107,0.08); }
        .nav-links a.active { color:var(--accent); }

        .container { max-width:700px;margin:0 auto;padding:32px 20px; }

        .page-header { margin-bottom:24px; }
        .page-header h2 { font-size:1.4rem;display:flex;align-items:center;gap:10px; }
        .page-header h2 i { color:var(--accent); }
        .page-header p { color:var(--text-dim);font-size:0.85rem;margin-top:4px; }

        .alert {
            padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:0.85rem;
            display:flex;align-items:center;gap:8px;
        }
        .alert-success { background:rgba(46,213,115,0.1);color:var(--success);border:1px solid rgba(46,213,115,0.2); }
        .alert-error { background:rgba(255,71,87,0.1);color:#ff4757;border:1px solid rgba(255,71,87,0.2); }

        .profile-card {
            background:var(--bg-card);border:1px solid var(--border);border-radius:16px;
            padding:36px 32px;box-shadow:0 4px 20px rgba(0,0,0,0.2);
        }

        .avatar-section {
            display:flex;align-items:center;gap:20px;margin-bottom:28px;
            padding-bottom:24px;border-bottom:1px solid var(--border);
        }
        .avatar-preview {
            width:90px;height:90px;border-radius:50%;overflow:hidden;
            border:3px solid var(--accent);flex-shrink:0;
            background:var(--bg);display:flex;align-items:center;justify-content:center;
            font-size:2.5rem;color:var(--text-dim);
        }
        .avatar-preview img { width:100%;height:100%;object-fit:cover; }
        .avatar-info h4 { font-size:1.1rem;margin-bottom:4px;color:var(--text);font-weight:700; }
        .avatar-info .user-role { color:var(--accent);font-size:0.82rem;font-weight:600; }
        .avatar-info .user-instansi { color:var(--text-dim);font-size:0.8rem; }
        .avatar-info .user-email { color:var(--text-dim);font-size:0.78rem; }
        .avatar-upload { margin-top:8px; }
        .avatar-upload input[type="file"] { display:none; }
        .avatar-upload label {
            display:inline-block;padding:6px 14px;border:1px solid var(--border);
            border-radius:6px;cursor:pointer;font-size:0.78rem;color:var(--text);
            transition:all 0.2s;
        }
        .avatar-upload label:hover { border-color:var(--accent);color:var(--accent); }

        .form-row {
            display:grid;grid-template-columns:1fr 1fr;gap:16px;
        }
        @media (max-width:500px) { .form-row { grid-template-columns:1fr; } }

        .form-group { margin-bottom:18px; }
        .form-group label {
            display:block;font-size:0.78rem;font-weight:600;margin-bottom:4px;
            color:var(--text-dim);text-transform:uppercase;letter-spacing:0.5px;
        }
        .form-group input, .form-group textarea {
            width:100%;padding:10px 14px;background:var(--input-bg);
            border:1px solid var(--border);border-radius:8px;color:var(--text);
            font-size:0.9rem;outline:none;transition:border-color 0.2s;
        }
        .form-group input:focus, .form-group textarea:focus { border-color:var(--accent); }
        .form-group textarea { resize:vertical;min-height:80px; }
        .form-group .hint { font-size:0.72rem;color:var(--text-dim);margin-top:4px; }

        .form-actions {
            display:flex;gap:12px;justify-content:flex-end;margin-top:28px;
            padding-top:24px;border-top:1px solid var(--border);
        }
        .btn {
            padding:10px 24px;border-radius:8px;font-weight:700;font-size:0.9rem;
            cursor:pointer;transition:all 0.2s;border:none;display:flex;align-items:center;gap:6px;
        }
        .btn-primary { background:var(--accent);color:#fff; }
        .btn-primary:hover { opacity:0.9;transform:translateY(-1px); }
        .btn-outline { background:transparent;border:1px solid var(--border);color:var(--text); }
        .btn-outline:hover { border-color:var(--accent);color:var(--accent); }

        .theme-toggle { position:fixed;top:16px;right:20px;background:var(--bg-card);border:1px solid var(--border);color:var(--text);padding:8px 14px;border-radius:20px;cursor:pointer;font-size:0.82rem;display:flex;align-items:center;gap:6px;z-index:100; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-brand">
            <div class="logo-icon"><i class="fas fa-water"></i></div>
            <h1>Solo FloodTrack<small>BPBD Kota Surakarta</small></h1>
        </div>
        <div class="nav-links">
            <a href="{{ route('home') }}"><i class="fas fa-house"></i> Beranda</a>
            <a href="{{ route('peta') }}"><i class="fas fa-map"></i> Peta</a>
            <a href="{{ route('tabel') }}"><i class="fas fa-table"></i> Data</a>
            <a href="{{ route('profile') }}" class="active"><i class="fas fa-user-gear"></i> Profil</a>
            <button onclick="toggleTheme()" style="background:var(--bg);border:1px solid var(--border);color:var(--nav-link);padding:6px 12px;border-radius:6px;cursor:pointer;font-size:0.82rem;" title="Ganti tema">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit"><i class="fas fa-right-from-bracket"></i> Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">

        <div class="page-header">
            <h2><i class="fas fa-user-gear"></i> Edit Profil</h2>
            <p>Kelola informasi profil Anda yang akan ditampilkan di sistem Solo FloodTrack</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success" id="alertSuccess"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error" id="alertError"><i class="fas fa-circle-exclamation"></i>
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-card">
            <form id="profileForm" enctype="multipart/form-data" onsubmit="return submitProfile(event)">
                @csrf

                <!-- Avatar Section -->
                <div class="avatar-section">
                    <div class="avatar-preview" id="avatarPreview">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar">
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <div class="avatar-info">
                        <h4 id="avatarName">{{ $user->name }}</h4>
                        @if($user->jabatan)
                            <div class="user-role" id="avatarRole"><i class="fas fa-briefcase"></i> {{ $user->jabatan }}</div>
                        @else
                            <div class="user-role" id="avatarRole" style="display:none;"></div>
                        @endif
                        @if($user->instansi)
                            <div class="user-instansi" id="avatarInstansi"><i class="fas fa-building"></i> {{ $user->instansi }}</div>
                        @else
                            <div class="user-instansi" id="avatarInstansi" style="display:none;"></div>
                        @endif
                        <div class="user-email"><i class="fas fa-envelope"></i> {{ $user->email }}</div>
                        <div class="avatar-upload">
                            <input type="file" name="avatar" id="avatarInput" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <label for="avatarInput"><i class="fas fa-camera"></i> Ganti Foto</label>
                        </div>
                    </div>
                </div>

                <!-- Form Fields -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="Nama lengkap Anda">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" placeholder="Username unik (opsional)">
                        <div class="hint">Digunakan sebagai nama tampilan di sistem</div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" value="{{ $user->email }}" disabled style="opacity:0.6;">
                    <div class="hint">Email tidak dapat diubah</div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}" placeholder="Contoh: Kepala Bidang, Staf, Relawan">
                    </div>
                </div>

                <div class="form-group">
                    <label>Instansi / Organisasi</label>
                    <input type="text" name="instansi" value="{{ old('instansi', $user->instansi) }}" placeholder="Contoh: BPBD Kota Surakarta, UGM, PMI">
                </div>

                <div class="form-group">
                    <label>Bio Singkat</label>
                    <textarea name="bio" placeholder="Ceritakan sedikit tentang peran Anda...">{{ old('bio', $user->bio) }}</textarea>
                    <div class="hint">Maksimal 500 karakter</div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('home') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button type="submit" id="btnSave" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Avatar preview
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            if (e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    document.getElementById('avatarPreview').innerHTML = '<img src="' + ev.target.result + '" alt="Preview">';
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // AJAX submit — hindari session loss di PHP built-in server Windows
        async function submitProfile(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSave');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

            const form = document.getElementById('profileForm');
            const formData = new FormData(form);
            // Hapus _token dari FormData — CSRF dikirim via header
            formData.delete('_token');

            // Hapus alert lama
            document.querySelectorAll('.alert').forEach(a => a.remove());

            try {
                const resp = await fetch('{{ route('profile.update') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                // Coba parse JSON, fallback ke teks
                const text = await resp.text();
                let data;
                try { data = JSON.parse(text); } catch(e) { data = { html: text }; }

                if (resp.ok && data.success) {
                    // Update avatar preview info
                    if (data.user) {
                        document.getElementById('avatarName').textContent = data.user.name;
                        if (data.user.jabatan) {
                            const el = document.getElementById('avatarRole');
                            el.style.display = '';
                            el.innerHTML = '<i class="fas fa-briefcase"></i> ' + data.user.jabatan;
                        }
                        if (data.user.instansi) {
                            const el = document.getElementById('avatarInstansi');
                            el.style.display = '';
                            el.innerHTML = '<i class="fas fa-building"></i> ' + data.user.instansi;
                        }
                        // Update form fields
                        document.querySelector('input[name="name"]').value = data.user.name;
                        document.querySelector('input[name="username"]').value = data.user.username || '';
                        document.querySelector('input[name="phone"]').value = data.user.phone || '';
                        document.querySelector('input[name="jabatan"]').value = data.user.jabatan || '';
                        document.querySelector('input[name="instansi"]').value = data.user.instansi || '';
                        document.querySelector('textarea[name="bio"]').value = data.user.bio || '';
                    }
                    // Update avatar preview kalau ada foto baru
                    if (data.avatar_url) {
                        document.getElementById('avatarPreview').innerHTML = '<img src="' + data.avatar_url + '" alt="Avatar">';
                    }
                    showAlert('Profil berhasil diperbarui!', 'success');
                } else if (data.errors) {
                    let errList = Object.values(data.errors).flat().map(e => '<li>' + e + '</li>').join('');
                    showAlert(errList, 'error');
                } else if (!resp.ok) {
                    showAlert('Error ' + resp.status + ': Gagal menyimpan. Pastikan semua field wajib diisi.', 'error');
                } else {
                    showAlert('Respon tidak dikenali. Silakan coba lagi.', 'error');
                }
            } catch(err) {
                console.error('Profile update error:', err);
                showAlert('Gagal: ' + (err.message || 'koneksi'), 'error');
            }

            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-floppy-disk"></i> Simpan Perubahan';
            return false;
        }

        function showAlert(msg, type) {
            const div = document.createElement('div');
            div.className = 'alert alert-' + type;
            div.style.marginBottom = '20px';
            const icon = type === 'success' ? 'circle-check' : 'circle-exclamation';
            div.innerHTML = '<i class="fas fa-' + icon + '"></i> ' + msg;
            const card = document.querySelector('.profile-card');
            card.parentNode.insertBefore(div, card);
            if (type === 'success') {
                setTimeout(() => div.remove(), 4000);
            }
        }

        // Theme toggle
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
            if (saved === 'light') {
                document.getElementById('themeIcon').className = 'fas fa-sun';
            }
        })();
    </script>
</body>
</html>

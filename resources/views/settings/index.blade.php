
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="student-dashboard">

    <div class="dashboard-layout">

        <!-- SIDEBAR -->
        <aside class="student-sidebar">

            <a href="{{ route('home') }}" class="dashboard-brand">
                ✦ EduFun
            </a>

            <nav class="sidebar-menu">

                <a href="{{ route('dashboard') }}" class="sidebar-link">
                    <span>▦</span> Ringkasan
                </a>

                <a href="{{ route('kursus.saya') }}" class="sidebar-link">
                    <span>▣</span> Kursus Saya
                </a>

                <a href="{{ route('kursus.index') }}" class="sidebar-link">
                    <span>⌕</span> Jelajahi Kursus
                </a>

                <a href="{{ route('jadwal.belajar') }}" class="sidebar-link">
                    <span>◷</span> Jadwal Belajar
                </a>

                <a href="{{ route('certificates.index') }}" class="sidebar-link">
                    <span>🏆</span> Sertifikat
                </a>

                <a href="{{ route('quizzes.history') }}" class="sidebar-link">
                    <span>▤</span> Riwayat Kuis
                </a>

                <a href="{{ route('settings.index') }}" class="sidebar-link active">
                    <span>⚙</span> Pengaturan
                </a>

            </nav>

            <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
                @csrf
                <button type="submit">Keluar</button>
            </form>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="dashboard-main">

            <header class="dashboard-topbar">

                <button type="button"
                        class="dashboard-menu-toggle"
                        id="dashboardMenuToggle"
                        aria-label="Buka menu">
                    ☰
                </button>

                <h1>Pengaturan Akun</h1>

                <div class="dashboard-profile">
                    <span>Hai, {{ $user->name }}! 👋</span>

                    <div class="profile-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>

            </header>

            <div class="dashboard-content">

                <section class="dashboard-welcome">
                    <h2>Pengaturan Akun ⚙️</h2>
                    <p>Kelola informasi profil dan keamanan akun EduFun kamu.</p>
                </section>

                <!-- NOTIFIKASI PROFIL -->
                @if (session('success_profile'))
                    <div class="settings-alert settings-success">
                        {{ session('success_profile') }}
                    </div>
                @endif

                <!-- NOTIFIKASI PASSWORD -->
                @if (session('success_password'))
                    <div class="settings-alert settings-success">
                        {{ session('success_password') }}
                    </div>
                @endif

                <!-- ERROR VALIDASI -->
                @if ($errors->any())
                    <div class="settings-alert settings-error">
                        <strong>Terjadi kesalahan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="settings-grid">

                    <!-- EDIT PROFIL -->
                    <section class="settings-card">

                        <div class="settings-card-heading">
                            <div class="settings-icon">👤</div>

                            <div>
                                <h3>Informasi Profil</h3>
                                <p>Perbarui informasi akun kamu.</p>
                            </div>
                        </div>

                        <form action="{{ route('settings.profile') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="settings-form-group">
                                <label for="name">Nama Lengkap</label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >
                            </div>

                            <div class="settings-form-group">
                                <label for="email">Alamat Email</label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Masukkan email"
                                    required
                                >
                            </div>

                            <button type="submit" class="settings-button">
                                Simpan Perubahan
                            </button>

                        </form>

                    </section>

                    <!-- UBAH PASSWORD -->
                    <section class="settings-card">

                        <div class="settings-card-heading">
                            <div class="settings-icon settings-icon-blue">🔒</div>

                            <div>
                                <h3>Keamanan Akun</h3>
                                <p>Ubah password untuk menjaga keamanan akun.</p>
                            </div>
                        </div>

                        <form action="{{ route('settings.password') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="settings-form-group">
                                <label for="current_password">Password Lama</label>

                                <input
                                    type="password"
                                    id="current_password"
                                    name="current_password"
                                    placeholder="Masukkan password lama"
                                    required
                                >
                            </div>

                            <div class="settings-form-group">
                                <label for="password">Password Baru</label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    required
                                >
                            </div>

                            <div class="settings-form-group">
                                <label for="password_confirmation">Konfirmasi Password Baru</label>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Ulangi password baru"
                                    required
                                >
                            </div>

                            <button type="submit" class="settings-button settings-button-blue">
                                Perbarui Password
                            </button>

                        </form>

                    </section>

                </div>

                <a href="{{ route('dashboard') }}" class="settings-back-link">
                    ← Kembali ke Dashboard
                </a>

            </div>

        </main>

    </div>

    <script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

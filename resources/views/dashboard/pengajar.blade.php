
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pengajar - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="student-dashboard">

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="student-sidebar" id="studentSidebar">

        <a href="{{ route('home') }}" class="dashboard-brand">
            ✦ EduFun
        </a>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}" class="sidebar-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('pengajar.kursus.index') }}" class="sidebar-link">
                <span>▣</span> Kelola Kursus
            </a>

            <a href="{{ route('pengajar.modul.courses') }}" class="sidebar-link">
                <span>▤</span> Kelola Modul
            </a>

            <a href="{{ route('pengajar.kuis.courses') }}" class="sidebar-link">
                <span>✎</span> Kelola Kuis
            </a>

            <a href="{{ route('pengajar.siswa.index') }}" class="sidebar-link">
                <span>♙</span> Data Siswa
            </a>

            <a href="{{ route('pengajar.rekap-nilai.index') }}" class="sidebar-link">
                <span>▤</span> Rekap Nilai
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>

    </aside>

    <!-- OVERLAY SIDEBAR MOBILE -->
    <div class="dashboard-sidebar-overlay" id="dashboardSidebarOverlay"></div>

    <!-- KONTEN UTAMA -->
    <main class="dashboard-main">

        <header class="dashboard-topbar">

            <button
                type="button"
                class="dashboard-menu-toggle"
                id="dashboardMenuToggle"
                aria-label="Buka menu"
                aria-expanded="false">
                ☰
            </button>

            <h1>Dashboard Pengajar</h1>

            <div class="dashboard-profile">

                <span>
                    Hai, {{ auth()->user()->name }}! 👋
                </span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            <!-- SAMBUTAN -->
            <section class="dashboard-welcome">

                <h2>
                    Selamat datang, {{ auth()->user()->name }}! 👋
                </h2>

                <p>
                    Kelola kursus dan pantau perkembangan belajar siswa di EduFun.
                </p>

            </section>

            <!-- STATISTIK -->
            <section class="dashboard-stats">

                <div class="stat-card stat-purple">
                    <div class="stat-icon">📚</div>
                    <div>
                        <p>Total Kursus</p>
                        <h3>4</h3>
                    </div>
                </div>

                <div class="stat-card stat-blue">
                    <div class="stat-icon">👨‍🎓</div>
                    <div>
                        <p>Total Siswa</p>
                        <h3>2</h3>
                    </div>
                </div>

                <div class="stat-card stat-yellow">
                    <div class="stat-icon">📝</div>
                    <div>
                        <p>Total Modul</p>
                        <h3>12</h3>
                    </div>
                </div>

            </section>

            <!-- AKSES CEPAT -->
            <section class="dashboard-learning-area">

                <div class="learning-column">

                    <h2 class="dashboard-section-title">
                        Menu Pengelolaan
                    </h2>

                    <!-- KELOLA KURSUS -->
                    <article class="learning-card">

                        <div class="learning-icon learning-pink">📚</div>

                        <div class="learning-info">
                            <h3>Kelola Kursus</h3>

                            <p>
                                Buat kursus baru dan atur informasi
                                pembelajaran yang akan diberikan kepada siswa.
                            </p>

                            <a href="{{ route('pengajar.kursus.index') }}">
                                Kelola Kursus →
                            </a>
                        </div>

                    </article>

                    <!-- KELOLA MODUL -->
                    <article class="learning-card">

                        <div class="learning-icon learning-blue">📖</div>

                        <div class="learning-info">
                            <h3>Kelola Modul</h3>

                            <p>
                                Tambahkan materi pembelajaran dan
                                susun urutan modul setiap kursus.
                            </p>

                            <a href="{{ route('pengajar.modul.courses') }}">
                                Kelola Modul →
                            </a>
                        </div>

                    </article>

                    <!-- KELOLA KUIS -->
                    <article class="learning-card">

                        <div class="learning-icon learning-pink">✏️</div>

                        <div class="learning-info">
                            <h3>Kelola Kuis</h3>

                            <p>
                                Buat pertanyaan, pilihan jawaban,
                                dan atur nilai kelulusan kuis.
                            </p>

                            <a href="{{ route('pengajar.kuis.courses') }}">
                                Kelola Kuis →
                            </a>
                        </div>

                    </article>

                    <!-- DATA SISWA -->
                    <article class="learning-card">

                        <div class="learning-icon learning-blue">👨‍🎓</div>

                        <div class="learning-info">
                            <h3>Data Siswa</h3>

                            <p>
                                Lihat siswa yang mengikuti kursus
                                dan pantau perkembangan belajarnya.
                            </p>

                            <a href="{{ route('pengajar.siswa.index') }}">
                                Lihat Data Siswa →
                            </a>
                        </div>

                    </article>

                    <!-- REKAP NILAI -->
                    <article class="learning-card">

                        <div class="learning-icon learning-pink">📊</div>

                        <div class="learning-info">
                            <h3>Rekap Nilai</h3>

                            <p>
                                Pantau hasil pengerjaan kuis,
                                nilai, dan status kelulusan siswa.
                            </p>

                            <a href="{{ route('pengajar.rekap-nilai.index') }}">
                                Lihat Rekap Nilai →
                            </a>
                        </div>

                    </article>

                </div>

                <!-- SIDEBAR KANAN -->
                <div class="learning-sidebar">

                    <div class="weekly-target">
                        <h3>Tips Mengajar 💡</h3>

                        <p>
                            Buat materi pembelajaran yang terstruktur
                            agar siswa lebih mudah memahami setiap topik.
                        </p>
                    </div>

                    <div class="daily-tip">
                        <h3>Informasi Pengajar</h3>

                        <p>
                            Gunakan menu pengelolaan untuk membuat
                            pengalaman belajar yang menarik bagi siswa.
                        </p>
                    </div>

                </div>

            </section>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

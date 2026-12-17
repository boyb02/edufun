
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Siswa - EduFun</title>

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

            <a href="{{ route('quizzes.history') }}" class="sidebar-link">
                <span>▤</span> Riwayat Kuis
            </a>

            <a href="{{ route('certificates.index') }}" class="sidebar-link">
                <span>🏆</span> Sertifikat
            </a>

            <a href="{{ route('settings.index') }}" class="sidebar-link">
                <span>⚙</span> Pengaturan
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>

    </aside>

    <!-- OVERLAY SIDEBAR MOBILE -->
    <div
        class="dashboard-sidebar-overlay"
        id="dashboardSidebarOverlay">
    </div>

    <!-- AREA KONTEN -->
    <main class="dashboard-main">

        <!-- TOPBAR -->
        <header class="dashboard-topbar">

            <button
                type="button"
                class="dashboard-menu-toggle"
                id="dashboardMenuToggle"
                aria-label="Buka menu navigasi">
                ☰
            </button>

            <h1>Dashboard Siswa</h1>

            <div class="dashboard-profile">

                <span>
                    Hai, {{ auth()->user()->name }}! 👋
                </span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <!-- DASHBOARD CONTENT -->
        <div class="dashboard-content">

            <!-- SAPAAN -->
            <section class="dashboard-welcome">

                <h2>
                    Selamat pagi, {{ auth()->user()->name }}! ☀
                </h2>

                <p>
                    Siap melanjutkan perjalanan belajarmu hari ini?
                </p>

            </section>

            <!-- STATISTIK -->
            <section class="dashboard-stats">

                <div class="stat-card stat-purple">

                    <div class="stat-icon">📚</div>

                    <div>
                        <p>Kursus Diikuti</p>

                        <h3>
                            {{ str_pad($totalKursus, 2, '0', STR_PAD_LEFT) }}
                        </h3>
                    </div>

                </div>

                <div class="stat-card stat-blue">

                    <div class="stat-icon">⏱</div>

                    <div>
                        <p>Jam Belajar</p>

                        <h3>
                            {{ number_format($jamBelajar, 1, ',', '.') }}
                        </h3>
                    </div>

                </div>

                <div class="stat-card stat-yellow">

                    <div class="stat-icon">🏆</div>

                    <div>
                        <p>Sertifikat</p>

                        <h3>
                            {{ str_pad($totalSertifikat, 2, '0', STR_PAD_LEFT) }}
                        </h3>
                    </div>

                </div>

            </section>

            <!-- AREA BELAJAR -->
            <section class="dashboard-learning-area">

                <!-- KOLOM KURSUS -->
                <div class="learning-column">

                    <h2 class="dashboard-section-title">
                        Lanjutkan belajar
                    </h2>

                    @forelse ($kursusSaya as $kursus)

                        <article class="learning-card">

                            <div class="learning-icon learning-pink">
                                ✦
                            </div>

                            <div class="learning-info">

                                <h3>{{ $kursus->title }}</h3>

                                <p>
                                    Modul {{ $kursus->modul_selesai }}
                                    dari {{ $kursus->total_modul }}
                                </p>

                                <div class="progress-wrapper">

                                    <div class="progress-track">

                                        <div
                                            class="progress-fill progress-pink"
                                            data-progress="{{ (int) $kursus->persentase }}">
                                        </div>

                                    </div>

                                    <span>{{ $kursus->persentase }}%</span>

                                </div>

                                <a href="{{ route('learning.show', ['slug' => $kursus->slug]) }}">
                                    Lanjutkan Belajar →
                                </a>

                            </div>

                        </article>

                    @empty

                        <article class="learning-card">

                            <div class="learning-icon learning-blue">
                                📚
                            </div>

                            <div class="learning-info">

                                <h3>Belum ada kursus</h3>

                                <p>
                                    Yuk, jelajahi kursus dan mulai
                                    perjalanan belajarmu!
                                </p>

                                <a href="{{ route('kursus.index') }}">
                                    Jelajahi Kursus
                                </a>

                            </div>

                        </article>

                    @endforelse

                </div>

                <!-- KOLOM KANAN -->
                <div class="learning-sidebar">

                    <div class="weekly-target">

                        <h3>Target minggu ini 🎯</h3>

                        <h2>4 / 5 jam</h2>

                        <p>
                            Sedikit lagi! Selesaikan satu jam belajar
                            untuk mencapai target.
                        </p>

                        <div class="target-progress">
                            <div style="width: 80%"></div>
                        </div>

                    </div>

                    <div class="daily-tip">

                        <h3>Tips belajar hari ini</h3>

                        <p>
                            Buat catatan kecil setelah menyelesaikan
                            setiap modul.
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

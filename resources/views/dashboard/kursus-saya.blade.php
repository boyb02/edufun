
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kursus Saya - EduFun</title>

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

            <a href="{{ route('dashboard') }}" class="sidebar-link">
                <span>▦</span> Ringkasan
            </a>

            <a href="{{ route('kursus.saya') }}" class="sidebar-link active">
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
                <span>☆</span> Sertifikat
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

    <!-- KONTEN UTAMA -->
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

            <h1>Kursus Saya</h1>

            <div class="dashboard-profile">

                <span>
                    Hai, {{ auth()->user()->name }}! 👋
                </span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <!-- KONTEN -->
        <div class="dashboard-content">

            <!-- SAMBUTAN -->
            <section class="dashboard-welcome">

                <h2>Perjalanan Belajarmu 📚</h2>

                <p>
                    Semua kursus yang sudah kamu ikuti tersedia di sini.
                    Lanjutkan belajar dan tingkatkan kemampuanmu!
                </p>

            </section>

            <!-- RINGKASAN -->
            <section class="dashboard-stats">

                <div class="stat-card stat-purple">

                    <div class="stat-icon">📚</div>

                    <div>
                        <p>Total Kursus</p>
                        <h3>
                            {{ str_pad($kursusSaya->count(), 2, '0', STR_PAD_LEFT) }}
                        </h3>
                    </div>

                </div>

                <div class="stat-card stat-blue">

                    <div class="stat-icon">✓</div>

                    <div>
                        <p>Kursus Selesai</p>
                        <h3>
                            {{ str_pad($kursusSaya->where('persentase', 100)->count(), 2, '0', STR_PAD_LEFT) }}
                        </h3>
                    </div>

                </div>

                <div class="stat-card stat-yellow">

                    <div class="stat-icon">🚀</div>

                    <div>
                        <p>Sedang Dipelajari</p>
                        <h3>
                            {{ str_pad($kursusSaya->where('persentase', '<', 100)->count(), 2, '0', STR_PAD_LEFT) }}
                        </h3>
                    </div>

                </div>

            </section>

            <!-- DAFTAR KURSUS -->
            <section class="my-courses-section">

                <div class="my-courses-heading">

                    <div>
                        <h2>Daftar Kursus</h2>
                        <p>Kursus yang telah kamu daftarkan.</p>
                    </div>

                    <a href="{{ route('kursus.index') }}" class="my-courses-explore">
                        + Jelajahi Kursus
                    </a>

                </div>

                <div class="my-courses-grid">

                    @forelse ($kursusSaya as $kursus)

                        <article class="my-course-card">

                            <div class="my-course-icon">
                                📖
                            </div>

                            <div class="my-course-content">

                                <span class="my-course-label">
                                    @if ($kursus->persentase >= 100)
                                        Kursus Selesai
                                    @else
                                        Sedang Dipelajari
                                    @endif
                                </span>

                                <h3>{{ $kursus->title }}</h3>

                                <p>
                                    {{ $kursus->description ?: 'Pelajari materi dan tingkatkan kemampuanmu melalui kursus ini.' }}
                                </p>

                                <div class="my-course-progress-info">

                                    <span>
                                        {{ $kursus->modul_selesai }}
                                        dari
                                        {{ $kursus->total_modul }}
                                        materi selesai
                                    </span>

                                    <strong>{{ $kursus->persentase }}%</strong>

                                </div>

                                <div class="my-course-progress-track">

                                    <div
                                        class="my-course-progress-fill"
                                        @style(['width' => $kursus->persentase . '%'])>
                                    </div>

                                </div>

                                <a
                                    href="{{ route('learning.show', ['slug' => $kursus->slug]) }}"
                                    class="my-course-button">

                                    @if ($kursus->persentase >= 100)
                                        Pelajari Kembali →
                                    @else
                                        Lanjutkan Belajar →
                                    @endif

                                </a>

                            </div>

                        </article>

                    @empty

                        <div class="my-course-empty">

                            <div>📚</div>

                            <h2>Belum Ada Kursus</h2>

                            <p>
                                Kamu belum mengikuti kursus apa pun.
                                Yuk, jelajahi kursus dan mulai belajar!
                            </p>

                            <a href="{{ route('kursus.index') }}">
                                Jelajahi Kursus
                            </a>

                        </div>

                    @endforelse

                </div>

            </section>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

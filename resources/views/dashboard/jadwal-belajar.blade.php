
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jadwal Belajar - EduFun</title>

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

            <a href="{{ route('kursus.saya') }}" class="sidebar-link">
                <span>▣</span> Kursus Saya
            </a>

            <a href="{{ route('kursus.index') }}" class="sidebar-link">
                <span>⌕</span> Jelajahi Kursus
            </a>

            <a href="{{ route('jadwal.belajar') }}" class="sidebar-link active">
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

            <h1>Jadwal Belajar</h1>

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

                <h2>Aktivitas Belajarmu 📅</h2>

                <p>
                    Lihat kembali materi yang telah kamu selesaikan
                    dan pantau perkembangan belajarmu.
                </p>

            </section>

            <!-- STATISTIK -->
            <section class="dashboard-stats">

                <div class="stat-card stat-purple">

                    <div class="stat-icon">📚</div>

                    <div>
                        <p>Materi Selesai</p>
                        <h3>{{ str_pad($totalSelesai, 2, '0', STR_PAD_LEFT) }}</h3>
                    </div>

                </div>

                <div class="stat-card stat-blue">

                    <div class="stat-icon">⏱</div>

                    <div>
                        <p>Total Jam Belajar</p>
                        <h3>{{ number_format($jamBelajar, 1, ',', '.') }}</h3>
                    </div>

                </div>

                <div class="stat-card stat-yellow">

                    <div class="stat-icon">🎯</div>

                    <div>
                        <p>Aktivitas Belajar</p>
                        <h3>{{ str_pad($aktivitasHarian->count(), 2, '0', STR_PAD_LEFT) }}</h3>
                    </div>

                </div>

            </section>

            <!-- RIWAYAT BELAJAR -->
            <section class="study-history-section">

                <div class="study-history-heading">
                    <div>
                        <h2>Riwayat Pembelajaran</h2>
                        <p>Daftar materi yang sudah kamu selesaikan.</p>
                    </div>
                </div>

                @forelse ($aktivitasHarian as $tanggal => $daftarAktivitas)

                    <div class="study-date-group">

                        <div class="study-date-heading">
                            <span>📅</span>

                            @if ($tanggal !== 'Tanggal tidak tersedia')
                                <h3>
                                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                                </h3>
                            @else
                                <h3>Tanggal tidak tersedia</h3>
                            @endif
                        </div>

                        @foreach ($daftarAktivitas as $item)

                            <article class="study-history-card">

                                <div class="study-history-icon">
                                    ✓
                                </div>

                                <div class="study-history-info">

                                    <h3>{{ $item->nama_modul }}</h3>

                                    <p>
                                        Kursus: {{ $item->nama_kursus }}
                                    </p>

                                    <div class="study-history-meta">

                                        <span>
                                            ⏱ {{ $item->duration }} menit
                                        </span>

                                        @if ($item->completed_at)
                                            <span>
                                                Jam:
                                                {{ \Carbon\Carbon::parse($item->completed_at)->format('H:i') }}
                                            </span>
                                        @endif

                                    </div>

                                </div>

                                <span class="study-history-status">
                                    ✓ Selesai
                                </span>

                            </article>

                        @endforeach

                    </div>

                @empty

                    <div class="study-history-empty">

                        <div>📅</div>

                        <h2>Belum Ada Aktivitas Belajar</h2>

                        <p>
                            Kamu belum menyelesaikan materi apa pun.
                            Mulai belajar dan aktivitasmu akan muncul di sini.
                        </p>

                        <a href="{{ route('kursus.index') }}">
                            Jelajahi Kursus
                        </a>

                    </div>

                @endforelse

            </section>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

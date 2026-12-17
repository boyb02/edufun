<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Kuis - EduFun</title>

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

            <a href="{{ route('dashboard') }}#sertifikat" class="sidebar-link">
                <span>☆</span> Sertifikat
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
                    id="dashboardMenuToggle">
                ☰
            </button>

            <h1>Daftar Kuis</h1>

            <div class="dashboard-profile">
                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>

        </header>


        <div class="dashboard-content">

            <!-- SAMBUTAN -->
            <section class="dashboard-welcome">
                <h2>Uji Pemahamanmu! 🧠</h2>

                <p>
                    Kerjakan kuis untuk mengukur pemahamanmu
                    setelah mempelajari materi kursus.
                </p>
            </section>


            <!-- INFORMASI KURSUS -->
            <section class="quiz-course-heading">

                <span>KURSUS YANG DIPILIH</span>

                <h2>{{ $kursus->title }}</h2>

                <p>
                    Pilih kuis di bawah ini untuk mulai menguji
                    kemampuan dan pengetahuanmu.
                </p>

            </section>


            <!-- DAFTAR KUIS -->
            <section class="quiz-list-section">

                <div class="quiz-list-heading">
                    <h2>Kuis Tersedia</h2>

                    <span>
                        {{ $kuis->count() }} kuis tersedia
                    </span>
                </div>


                <div class="quiz-grid">

                    @forelse ($kuis as $index => $item)

                        <article class="quiz-card">

                            <div class="quiz-card-icon">
                                📝
                            </div>

                            <div class="quiz-card-content">

                                <span class="quiz-card-label">
                                    KUIS {{ $index + 1 }}
                                </span>

                                <h3>{{ $item->title }}</h3>

                                <p>
                                    {{ $item->description ?: 'Uji pemahamanmu melalui soal pilihan ganda.' }}
                                </p>

                                <div class="quiz-card-info">

                                    <span>
                                        ⏱ {{ $item->duration }} menit
                                    </span>

                                    <span>
                                        🎯 Nilai minimum:
                                        {{ $item->passing_score }}
                                    </span>

                                </div>

                                <a href="{{ route('quizzes.show', ['quizId' => $item->id]) }}"
                                   class="quiz-start-button">

                                    Mulai Kuis →

                                </a>

                            </div>

                        </article>

                    @empty

                        <div class="quiz-empty">

                            <div>📚</div>

                            <h2>Belum Ada Kuis</h2>

                            <p>
                                Belum ada kuis yang diterbitkan
                                untuk kursus ini.
                            </p>

                            <a href="{{ route('kursus.saya') }}">
                                Kembali ke Kursus Saya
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
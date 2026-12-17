
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - EduFun</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="student-dashboard">

<div class="dashboard-layout">

    {{-- SIDEBAR --}}
    <aside class="student-sidebar">

        <a href="{{ route('home') }}" class="dashboard-brand">
            ✦ EduFun
        </a>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}" class="sidebar-link">
                ▦ Dashboard
            </a>

            <a href="{{ route('pengajar.kursus.index') }}" class="sidebar-link">
                ▣ Kelola Kursus
            </a>

            <a href="{{ route('pengajar.modul.courses') }}" class="sidebar-link">
                ▤ Kelola Modul
            </a>

            <a href="{{ route('pengajar.kuis.courses') }}" class="sidebar-link">
                ✎ Kelola Kuis
            </a>

            <a href="{{ route('pengajar.siswa.index') }}" class="sidebar-link active">
                ♙ Data Siswa
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>

    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="dashboard-main">

        <header class="dashboard-topbar">

            <h1>Detail Siswa</h1>

            <div class="dashboard-profile">
                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>

        </header>

        <div class="dashboard-content">

            {{-- KEMBALI --}}
            <a href="{{ route('pengajar.siswa.index') }}"
               class="student-detail-back">
                ← Kembali ke Data Siswa
            </a>

            {{-- PROFIL SISWA --}}
            <section class="student-profile-card">

                <div class="student-profile-avatar">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>

                <div class="student-profile-info">

                    <span class="student-detail-label">
                        PROFIL SISWA
                    </span>

                    <h2>{{ $student->name }}</h2>

                    <p>{{ $student->email }}</p>

                    <span class="student-status-badge
                        {{ $student->status === 'aktif' ? 'status-active' : 'status-other' }}">
                        {{ ucfirst($student->status) }}
                    </span>

                </div>

            </section>

            {{-- INFORMASI KURSUS --}}
            <section class="student-course-detail-card">

                <span class="student-detail-label">
                    KURSUS YANG DIIKUTI
                </span>

                <h2>📚 {{ $course->title }}</h2>

                <p>
                    Tanggal pendaftaran:

                    <strong>
                        {{ $student->enrolled_at
                            ? \Carbon\Carbon::parse($student->enrolled_at)->format('d M Y')
                            : '-' }}
                    </strong>
                </p>

            </section>

            {{-- PROGRES BELAJAR --}}
            <h2 class="student-section-title">
                Progres Belajar 📈
            </h2>

            <section class="student-progress-card">

                <div class="student-progress-top">

                    <div>
                        <p>Modul Selesai</p>

                        <h2>
                            {{ $completedModules }} dari {{ $totalModules }} Modul
                        </h2>
                    </div>

                    <div class="student-progress-percent">
                        {{ $progressPercentage }}%
                    </div>

                </div>

                <div class="student-progress-track">

                    <div class="student-progress-fill"
                         data-progress="{{ $progressPercentage }}">
                    </div>

                </div>

                <p class="student-progress-caption">
                    {{ $progressPercentage === 100
                        ? 'Hebat! Semua modul kursus telah diselesaikan.'
                        : 'Persentase penyelesaian materi pembelajaran siswa.' }}
                </p>

            </section>

            {{-- DAFTAR MODUL --}}
            <section class="student-detail-section">

                <div class="student-detail-section-heading">

                    <div>
                        <h2>Daftar Modul 📖</h2>

                        <p>
                            Pantau penyelesaian setiap materi pembelajaran.
                        </p>
                    </div>

                </div>

                <div class="student-module-list">

                    @forelse($modules as $index => $module)

                        <div class="student-module-item">

                            <div class="student-module-number">
                                {{ $index + 1 }}
                            </div>

                            <div class="student-module-info">

                                <strong>{{ $module->title }}</strong>

                                <span>
                                    ⏱ {{ $module->duration }} menit
                                </span>

                            </div>

                            @if($module->is_completed)

                                <span class="student-status-badge status-active">
                                    ✓ Selesai
                                </span>

                            @else

                                <span class="student-status-badge status-other">
                                    Belum Selesai
                                </span>

                            @endif

                        </div>

                    @empty

                        <div class="student-detail-empty">
                            Belum ada modul pada kursus ini.
                        </div>

                    @endforelse

                </div>

            </section>

            {{-- HASIL KUIS --}}
            <section class="student-detail-section">

                <div class="student-detail-section-heading">

                    <div>
                        <h2>Hasil Kuis 📝</h2>

                        <p>
                            Nilai pengerjaan kuis siswa pada kursus ini.
                        </p>
                    </div>

                </div>

                <div class="student-quiz-list">

                    @forelse($quizzes as $quiz)

                        <div class="student-quiz-item">

                            <div class="student-quiz-info">

                                <strong>{{ $quiz->title }}</strong>

                                <span>
                                    Nilai kelulusan: {{ $quiz->passing_score }}
                                </span>

                            </div>

                            @if($quiz->latest_attempt && $quiz->latest_attempt->completed_at)

                                <div class="student-quiz-result">

                                    <strong class="student-quiz-score">
                                        {{ $quiz->latest_attempt->score }}
                                    </strong>

                                    @if($quiz->latest_attempt->is_passed)

                                        <span class="student-status-badge status-active">
                                            Lulus
                                        </span>

                                    @else

                                        <span class="student-status-badge status-other">
                                            Belum Lulus
                                        </span>

                                    @endif

                                </div>

                            @else

                                <span class="student-status-badge status-other">
                                    Belum Dikerjakan
                                </span>

                            @endif

                        </div>

                    @empty

                        <div class="student-detail-empty">
                            Belum ada kuis yang dipublikasikan pada kursus ini.
                        </div>

                    @endforelse

                </div>

            </section>

        </div>

    </main>

</div>

{{-- JAVASCRIPT PROGRES --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const progressBar = document.querySelector('.student-progress-fill');

    if (progressBar) {

        const progress = Number(progressBar.dataset.progress);

        progressBar.style.width =
            Math.min(100, Math.max(0, progress)) + '%';

    }

});
</script>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

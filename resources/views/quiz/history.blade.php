<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kuis - EduFun</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="quiz-page">

    <header class="quiz-header">
        <a href="{{ route('dashboard') }}" class="quiz-brand">
            <span class="quiz-brand-icon">E</span>
            <span>EduFun</span>
        </a>

        <span class="quiz-header-label">Riwayat Pembelajaran</span>
    </header>

    <main class="quiz-container">

        <section class="history-heading">
            <span class="quiz-label">REKAM JEJAK BELAJAR</span>
            <h1>Riwayat Kuis Saya</h1>
            <p>Lihat hasil dan perkembangan kuis yang sudah kamu kerjakan.</p>
        </section>

        <section class="history-summary">
            <div class="history-summary-card">
                <span>Total Pengerjaan</span>
                <strong>{{ $riwayat->count() }}</strong>
            </div>

            <div class="history-summary-card">
                <span>Kuis Lulus</span>
                <strong>{{ $riwayat->where('is_passed', 1)->count() }}</strong>
            </div>

            <div class="history-summary-card">
                <span>Belum Lulus</span>
                <strong>{{ $riwayat->where('is_passed', 0)->count() }}</strong>
            </div>
        </section>

        <section class="history-list">

            <h2>Daftar Hasil Kuis</h2>

            @forelse ($riwayat as $item)

                <article class="history-card">

                    <div class="history-card-info">
                        <span class="history-course">
                            {{ $item->course_title }}
                        </span>

                        <h3>{{ $item->quiz_title }}</h3>

                        <p>
                            Selesai:
                            {{ $item->completed_at
                                ? \Carbon\Carbon::parse($item->completed_at)->format('d M Y, H:i')
                                : '-' }}
                        </p>
                    </div>

                    <div class="history-card-result">
                        <div class="history-score">
                            <strong>{{ $item->score }}</strong>
                            <span>Nilai</span>
                        </div>

                        <span class="history-status {{ $item->is_passed ? 'passed' : 'failed' }}">
                            {{ $item->is_passed ? 'Lulus' : 'Belum Lulus' }}
                        </span>

                        <small>
                            Batas nilai: {{ $item->passing_score }}
                        </small>
                    </div>

                </article>

            @empty

                <div class="history-empty">
                    <div>📚</div>
                    <h3>Belum Ada Riwayat Kuis</h3>
                    <p>Kamu belum pernah menyelesaikan kuis. Yuk, mulai belajar!</p>

                    <a href="{{ route('kursus.index') }}" class="quiz-submit-button">
                        Jelajahi Kursus
                    </a>
                </div>

            @endforelse

        </section>

        <div class="history-back">
            <a href="{{ route('dashboard') }}">← Kembali ke Dashboard</a>
        </div>

    </main>

</body>
</html>
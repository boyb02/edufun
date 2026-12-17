<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Kuis - EduFun</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="quiz-page">

    <!-- HEADER -->
    <header class="quiz-header">
        <a href="{{ route('dashboard') }}" class="quiz-brand">
            <span class="quiz-brand-icon">E</span>
            <span>EduFun</span>
        </a>

        <span class="quiz-header-label">Hasil Evaluasi</span>
    </header>


    <main class="quiz-container">

        <!-- RINGKASAN HASIL -->
        <section class="result-card">

            <div class="result-icon">
                {{ $hasil->is_passed ? '🎉' : '📚' }}
            </div>

            <span class="quiz-label">HASIL PENGERJAAN KUIS</span>

            <h1>
                {{ $hasil->is_passed ? 'Selamat, Kamu Lulus!' : 'Tetap Semangat!' }}
            </h1>

            <p class="result-description">
                {{ $hasil->is_passed
                    ? 'Kamu berhasil mencapai nilai kelulusan. Terus tingkatkan kemampuanmu!'
                    : 'Jangan menyerah! Pelajari kembali materi dan tingkatkan hasil belajarmu.' }}
            </p>

            <div class="result-score">
                <span>Nilai Kamu</span>

                <strong>{{ $hasil->score }}</strong>

                <small>
                    Nilai kelulusan: {{ $hasil->passing_score }}
                </small>
            </div>

            <div class="result-status {{ $hasil->is_passed ? 'passed' : 'failed' }}">
                {{ $hasil->is_passed ? 'LULUS' : 'BELUM LULUS' }}
            </div>

            <h3>{{ $hasil->title }}</h3>

        </section>


        <!-- STATISTIK JAWABAN -->
        <section class="result-statistics">

            <div class="result-stat-item">
                <span class="result-stat-icon">📝</span>
                <div>
                    <strong>{{ $totalSoal }}</strong>
                    <span>Total Soal</span>
                </div>
            </div>

            <div class="result-stat-item">
                <span class="result-stat-icon">✅</span>
                <div>
                    <strong>{{ $jumlahBenar }}</strong>
                    <span>Jawaban Benar</span>
                </div>
            </div>

            <div class="result-stat-item">
                <span class="result-stat-icon">❌</span>
                <div>
                    <strong>{{ $jumlahSalah }}</strong>
                    <span>Jawaban Salah</span>
                </div>
            </div>

        </section>


        <!-- PEMBAHASAN -->
        <section class="result-review">

            <div class="result-review-heading">
                <div>
                    <span class="quiz-label">EVALUASI PEMBELAJARAN</span>
                    <h2>Pembahasan Jawaban</h2>
                    <p>
                        Periksa kembali jawabanmu dan pelajari jawaban yang benar.
                    </p>
                </div>
            </div>


            @foreach ($detailSoal as $index => $item)

                @php
                    $benar = (int) $item->is_correct === 1;
                @endphp

                <article class="review-question-card">

                    <div class="review-question-header">

                        <span class="question-number">
                            Soal {{ $index + 1 }}
                        </span>

                        <span class="review-status {{ $benar ? 'correct' : 'incorrect' }}">
                            {{ $benar ? '✓ Benar' : '✕ Salah' }}
                        </span>

                    </div>


                    <h3>{{ $item->question_text }}</h3>


                    <!-- JAWABAN SISWA -->
                    <div class="review-answer {{ $benar ? 'answer-correct' : 'answer-incorrect' }}">

                        <span>Jawaban Kamu</span>

                        <strong>
                            @if ($item->pilihan_siswa)
                                {{ $item->pilihan_siswa }}.
                                {{ $item->teks_jawaban_siswa }}
                            @else
                                Tidak dijawab
                            @endif
                        </strong>

                    </div>


                    <!-- KUNCI JAWABAN -->
                    <div class="review-answer answer-key">

                        <span>Jawaban yang Benar</span>

                        <strong>
                            {{ $item->pilihan_benar }}.
                            {{ $item->teks_jawaban_benar }}
                        </strong>

                    </div>

                </article>

            @endforeach

        </section>


        <!-- TOMBOL NAVIGASI -->
        <section class="result-navigation">

            <a href="{{ route('quizzes.history') }}" class="result-history-button">
                Lihat Riwayat Kuis
            </a>

            <a href="{{ route('dashboard') }}" class="quiz-submit-button">
                Kembali ke Dashboard
            </a>

        </section>

    </main>

</body>
</html>
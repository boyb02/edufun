<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kuis->title }} - EduFun</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="quiz-page">

    <header class="quiz-header">
        <a href="{{ route('dashboard') }}" class="quiz-brand">
            <span class="quiz-brand-icon">E</span>
            <span>EduFun</span>
        </a>

        <span class="quiz-header-label">Halaman Pengerjaan Kuis</span>
    </header>

    <main class="quiz-container">

        <section class="quiz-intro">
            <div>
                <span class="quiz-label">EVALUASI PEMBELAJARAN</span>
                <h1>{{ $kuis->title }}</h1>
                <p>Jawablah semua pertanyaan dengan teliti dan benar.</p>
            </div>

            <div class="quiz-timer-card">
                <span>Waktu Tersisa</span>
                <strong id="quizTimer">20:00</strong>
            </div>
        </section>

        <section class="quiz-info">
            <div class="quiz-info-item">
                <span>Jumlah Soal</span>
                <strong>{{ $soal->count() }} Soal</strong>
            </div>

            <div class="quiz-info-item">
                <span>Durasi</span>
                <strong>{{ $kuis->duration }} Menit</strong>
            </div>

            <div class="quiz-info-item">
                <span>Nilai Kelulusan</span>
                <strong>{{ $kuis->passing_score }}</strong>
            </div>
        </section>

        <form
            action="{{ route('quizzes.submit', $kuis->id) }}"
            method="POST"
            id="quizForm"
            data-duration="{{ $kuis->duration }}"
        >
            @csrf

            @foreach ($soal as $index => $item)
                <section class="question-card">

                    <div class="question-heading">
                        <span class="question-number">
                            Soal {{ $index + 1 }}
                        </span>

                        <span class="question-points">
                            {{ $item->points }} Poin
                        </span>
                    </div>

                    <h3>{{ $item->question_text }}</h3>

                    <div class="question-options">
                        @foreach ($item->pilihan as $pilihan)
                            <label class="option-item">
                                <input
                                    type="radio"
                                    name="answers[{{ $item->id }}]"
                                    value="{{ $pilihan->id }}"
                                >

                                <span class="option-letter">
                                    {{ $pilihan->option_label }}
                                </span>

                                <span class="option-text">
                                    {{ $pilihan->option_text }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                </section>
            @endforeach

            <section class="quiz-submit-card">
                <div>
                    <h3>Sudah selesai mengerjakan?</h3>
                    <p>Pastikan jawaban sudah diperiksa sebelum dikumpulkan.</p>
                </div>

                <button type="submit" class="quiz-submit-button">
                    Kumpulkan Jawaban
                </button>
            </section>

        </form>

    </main>

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
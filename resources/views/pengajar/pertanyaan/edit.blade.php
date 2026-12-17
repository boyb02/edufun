
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pertanyaan - EduFun</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="student-dashboard">

<div class="dashboard-layout">

    <aside class="student-sidebar">
        <a href="{{ route('home') }}" class="dashboard-brand">✦ EduFun</a>

        <nav class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="sidebar-link">
                ▦ Dashboard
            </a>

            <a href="{{ route('pengajar.kursus.index') }}" class="sidebar-link">
                ▣ Kelola Kursus
            </a>

            <a href="{{ route('pengajar.kuis.courses') }}" class="sidebar-link active">
                ✎ Kelola Kuis
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-topbar">
            <h1>Edit Pertanyaan</h1>

            <div class="dashboard-profile">
                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="dashboard-content">

            <div class="question-form-heading">
                <h2>Edit Pertanyaan ✏️</h2>
                <p>Kuis: {{ $quiz->title }}</p>
            </div>

            {{-- Notifikasi berhasil --}}
            @if(session('success'))
                <div class="question-alert question-alert-success">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- Notifikasi gagal --}}
            @if(session('error'))
                <div class="question-alert question-alert-error">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            {{-- Validasi --}}
            @if($errors->any())
                <div class="question-alert question-alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @php
                $optionByLabel = $options->keyBy('option_label');
                $correctOption = $options->firstWhere('is_correct', 1);
            @endphp

            <form action="{{ route('pengajar.pertanyaan.update', $question->id) }}"
                  method="POST"
                  class="question-form">

                @csrf
                @method('PUT')

                {{-- Teks pertanyaan --}}
                <div class="question-form-group">
                    <label for="question_text">
                        Teks Pertanyaan
                    </label>

                    <textarea
                        id="question_text"
                        name="question_text"
                        rows="4"
                        required>{{ old('question_text', $question->question_text) }}</textarea>
                </div>

                {{-- Poin pertanyaan --}}
                <div class="question-form-group">
                    <label for="points">
                        Poin Pertanyaan
                    </label>

                    <input
                        type="number"
                        id="points"
                        name="points"
                        min="1"
                        value="{{ old('points', $question->points) }}"
                        required>
                </div>

                <div class="question-form-divider"></div>

                <h3>Pilihan Jawaban</h3>

                <p class="question-form-help">
                    Perbarui pilihan jawaban A sampai D dan tentukan satu jawaban yang benar.
                </p>

                {{-- Pilihan jawaban --}}
                @foreach(['A', 'B', 'C', 'D'] as $label)

                    @php
                        $savedOption = $optionByLabel->get($label);

                        $optionValue = old(
                            'options.'.$label,
                            $savedOption ? $savedOption->option_text : ''
                        );

                        $correctAnswer = old(
                            'correct_answer',
                            $correctOption ? $correctOption->option_label : ''
                        );
                    @endphp

                    <div class="answer-input-card">

                        <label for="option_{{ $label }}">
                            Pilihan {{ $label }}
                        </label>

                        <input
                            type="text"
                            id="option_{{ $label }}"
                            name="options[{{ $label }}]"
                            value="{{ $optionValue }}"
                            placeholder="Masukkan pilihan jawaban {{ $label }}"
                            required>

                        <label class="correct-answer-select">

                            <input
                                type="radio"
                                name="correct_answer"
                                value="{{ $label }}"
                                {{ $correctAnswer === $label ? 'checked' : '' }}
                                required>

                            Jadikan jawaban benar

                        </label>

                    </div>

                @endforeach

                <div class="question-form-actions">

                    <a href="{{ route('pengajar.pertanyaan.index', $question->quiz_id) }}"
                       class="question-cancel-btn">
                        Batal
                    </a>

                    <button type="submit" class="question-primary-btn">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </main>
</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>
    
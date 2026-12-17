
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pertanyaan - EduFun</title>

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
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('pengajar.kursus.index') }}" class="sidebar-link">
                <span>▣</span> Kelola Kursus
            </a>

            <a href="{{ route('pengajar.modul.courses') }}" class="sidebar-link">
                <span>▤</span> Kelola Modul
            </a>

            <a href="{{ route('pengajar.kuis.courses') }}" class="sidebar-link active">
                <span>✎</span> Kelola Kuis
            </a>

            <a href="#siswa" class="sidebar-link">
                <span>♙</span> Data Siswa
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="dashboard-main">

        <!-- TOPBAR -->
        <header class="dashboard-topbar">

            <button type="button"
                    class="dashboard-menu-toggle"
                    id="dashboardMenuToggle"
                    aria-label="Buka menu">
                ☰
            </button>

            <h1>Kelola Pertanyaan</h1>

            <div class="dashboard-profile">

                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            <!-- HEADING -->
            <section class="question-heading">

                <div>
                    <h2>{{ $quiz->title }}</h2>

                    <p>Kursus: {{ $quiz->course_title }}</p>

                    <p>
                        Kelola pertanyaan dan pilihan jawaban untuk kuis ini.
                    </p>
                </div>

                <a href="{{ route('pengajar.pertanyaan.create', $quiz->id) }}"
                   class="question-primary-btn">
                    + Tambah Pertanyaan
                </a>

            </section>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="question-alert question-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="question-alert question-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="question-alert question-alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- RINGKASAN -->
            <div class="question-summary">

                <div>
                    <span>Total Pertanyaan</span>
                    <strong>{{ $questions->count() }}</strong>
                </div>

                <div>
                    <span>Nama Kuis</span>
                    <strong>{{ $quiz->title }}</strong>
                </div>

            </div>

            <!-- DAFTAR PERTANYAAN -->
            @forelse($questions as $index => $question)

                <article class="question-card">

                    <!-- HEADER PERTANYAAN -->
                    <div class="question-card-header">

                        <div>
                            <span class="question-number">
                                Pertanyaan {{ $index + 1 }}
                            </span>

                            <span class="question-points">
                                {{ $question->points }} Poin
                            </span>
                        </div>

                        <div class="question-actions">

                            <a href="{{ route('pengajar.pertanyaan.edit', $question->id) }}"
                               class="question-edit-btn">
                                Edit
                            </a>

                            <form action="{{ route('pengajar.pertanyaan.destroy', $question->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="question-delete-btn">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                    <!-- TEKS PERTANYAAN -->
                    <h3>{{ $question->question_text }}</h3>

                    <!-- PILIHAN JAWABAN -->
                    <div class="question-options-list">

                        @foreach($question->options as $option)

                            <div class="question-option {{ $option->is_correct ? 'correct-option' : '' }}">

                                <span>{{ $option->option_label }}.</span>

                                <p>{{ $option->option_text }}</p>

                                @if($option->is_correct)
                                    <span class="correct-label">
                                        ✓ Jawaban Benar
                                    </span>
                                @endif

                            </div>

                        @endforeach

                    </div>

                </article>

            @empty

                <!-- JIKA BELUM ADA PERTANYAAN -->
                <div class="question-empty">

                    <div>📝</div>

                    <h3>Belum Ada Pertanyaan</h3>

                    <p>
                        Mulai tambahkan pertanyaan untuk kuis ini.
                    </p>

                    <a href="{{ route('pengajar.pertanyaan.create', $quiz->id) }}"
                       class="question-primary-btn">
                        + Tambah Pertanyaan Pertama
                    </a>

                </div>

            @endforelse

            <!-- KEMBALI -->
            <div class="history-back">

                <a href="{{ route('pengajar.kuis.index', $quiz->course_id) }}">
                    ← Kembali ke Daftar Kuis
                </a>

            </div>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

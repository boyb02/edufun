
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pertanyaan - EduFun</title>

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

            <h1>Tambah Pertanyaan</h1>

            <div class="dashboard-profile">

                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            <!-- HEADING -->
            <section class="question-form-heading">

                <h2>Tambah Pertanyaan Baru 📝</h2>

                <p>
                    Kuis: {{ $quiz->title }}
                </p>

                <p>
                    Masukkan pertanyaan dan empat pilihan jawaban.
                    Tentukan satu pilihan sebagai jawaban yang benar.
                </p>

            </section>

            <!-- PESAN VALIDASI -->
            @if($errors->any())

                <div class="question-alert question-alert-error">

                    <strong>Terjadi kesalahan:</strong>

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>

            @endif

            <!-- FORM TAMBAH PERTANYAAN -->
            <form action="{{ route('pengajar.pertanyaan.store', $quiz->id) }}"
                  method="POST"
                  class="question-form">

                @csrf

                <!-- TEKS PERTANYAAN -->
                <div class="question-form-group">

                    <label for="question_text">
                        Teks Pertanyaan
                    </label>

                    <textarea id="question_text"
                              name="question_text"
                              rows="4"
                              placeholder="Masukkan pertanyaan kuis..."
                              required>{{ old('question_text') }}</textarea>

                </div>

                <!-- POIN -->
                <div class="question-form-group">

                    <label for="points">
                        Poin Pertanyaan
                    </label>

                    <input type="number"
                           id="points"
                           name="points"
                           min="1"
                           value="{{ old('points', 1) }}"
                           required>

                    <small>
                        Tentukan jumlah poin yang diperoleh siswa
                        apabila menjawab pertanyaan dengan benar.
                    </small>

                </div>

                <div class="question-form-divider"></div>

                <!-- PILIHAN JAWABAN -->
                <h3>Pilihan Jawaban</h3>

                <p class="question-form-help">
                    Isi empat pilihan jawaban dan pilih satu jawaban yang benar.
                </p>

                @foreach(['A', 'B', 'C', 'D'] as $label)

                    <div class="answer-input-card">

                        <label for="option_{{ $label }}">
                            Pilihan {{ $label }}
                        </label>

                        <input type="text"
                               id="option_{{ $label }}"
                               name="options[{{ $label }}]"
                               value="{{ old('options.'.$label) }}"
                               placeholder="Masukkan pilihan jawaban {{ $label }}"
                               required>

                        <label class="correct-answer-select">

                            <input type="radio"
                                   name="correct_answer"
                                   value="{{ $label }}"
                                   {{ old('correct_answer') === $label ? 'checked' : '' }}
                                   required>

                            Jadikan jawaban benar

                        </label>

                    </div>

                @endforeach

                <!-- TOMBOL -->
                <div class="question-form-actions">

                    <a href="{{ route('pengajar.pertanyaan.index', $quiz->id) }}"
                       class="question-cancel-btn">
                        Batal
                    </a>

                    <button type="submit" class="question-primary-btn">
                        Simpan Pertanyaan
                    </button>

                </div>

            </form>

            <!-- KEMBALI -->
            <div class="history-back">

                <a href="{{ route('pengajar.pertanyaan.index', $quiz->id) }}">
                    ← Kembali ke Daftar Pertanyaan
                </a>

            </div>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kuis - EduFun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

<div class="page-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('home') }}" class="brand">
            ✦ EduFun
        </a>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav>

            <a href="{{ route('dashboard') }}">
                <span class="sidebar-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('pengajar.kursus.index') }}">
                <span class="sidebar-icon">▣</span>
                Kelola Kursus
            </a>

            <a href="{{ route('pengajar.modul.courses') }}">
                <span class="sidebar-icon">▤</span>
                Kelola Modul
            </a>

            <a href="{{ route('pengajar.kuis.courses') }}" class="active">
                <span class="sidebar-icon">✎</span>
                Kelola Kuis
            </a>

            <a href="#siswa">
                <span class="sidebar-icon">♙</span>
                Data Siswa
            </a>

        </nav>

        <div class="sidebar-label" style="margin-top: 28px;">
            AKUN
        </div>

        <a href="{{ route('settings.index') }}">
            <span class="sidebar-icon">⚙</span>
            Pengaturan
        </a>

        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf

            <button type="submit">
                Keluar
            </button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <h5>Panel Pengajar</h5>

            <div class="profile-name">
                Hai, {{ Auth::user()->name }}! 👋
            </div>

        </div>

        <!-- HEADING -->
        <div class="page-heading">

            <div>
                <h2>Kelola Kuis</h2>

                <p>
                    Kelola evaluasi dan latihan untuk setiap kursus.
                </p>
            </div>

            <a href="{{ route('pengajar.kuis.create', $course->id) }}"
               class="btn-add">
                + Tambah Kuis
            </a>

        </div>

        <!-- INFORMASI KURSUS -->
        <div class="course-info">

            <small>KURSUS YANG DIPILIH</small>

            <h4>{{ $course->title }}</h4>

        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        <!-- DAFTAR KUIS -->
        @forelse($quizzes as $quiz)

            <div class="quiz-card">

                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">

                    <div>

                        <div class="quiz-title">
                            {{ $quiz->title }}
                        </div>

                        <div class="quiz-description">
                            {{ $quiz->description ?: 'Belum ada deskripsi kuis.' }}
                        </div>

                    </div>

                    <div>

                        @if($quiz->is_published)

                            <span class="status status-published">
                                Dipublikasikan
                            </span>

                        @else

                            <span class="status status-draft">
                                Draft
                            </span>

                        @endif

                    </div>

                </div>

                <!-- INFORMASI KUIS -->
                <div class="quiz-meta">

                    <span>
                        📝 {{ $quiz->question_count }} Pertanyaan
                    </span>

                    <span>
                        ⏱ {{ $quiz->duration }} Menit
                    </span>

                    <span>
                        🎯 Nilai Kelulusan {{ $quiz->passing_score }}
                    </span>

                </div>

                <!-- AKSI KUIS -->
                <div class="quiz-actions">

                    <!-- KELOLA PERTANYAAN -->
                    <a href="{{ route('pengajar.pertanyaan.index', $quiz->id) }}"
                       class="action-btn btn-manage-questions">
                        📝 Kelola Pertanyaan
                    </a>

                    <!-- EDIT KUIS -->
                    <a href="{{ route('pengajar.kuis.edit', $quiz->id) }}"
                       class="action-btn btn-edit">
                        Edit Kuis
                    </a>

                    <!-- PUBLIKASI KUIS -->
                    <form action="{{ route('pengajar.kuis.publish', $quiz->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="action-btn btn-publish">

                            {{ $quiz->is_published
                                ? 'Batalkan Publikasi'
                                : 'Publikasikan' }}

                        </button>

                    </form>

                    <!-- HAPUS KUIS -->
                    <form action="{{ route('pengajar.kuis.destroy', $quiz->id) }}"
                          method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kuis ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="action-btn btn-delete">
                            Hapus
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <!-- JIKA BELUM ADA KUIS -->
            <div class="empty-state">

                <div class="empty-icon">📝</div>

                <h5 class="fw-bold text-dark">
                    Belum Ada Kuis
                </h5>

                <p>
                    Tambahkan kuis pertama untuk kursus ini.
                </p>

                <a href="{{ route('pengajar.kuis.create', $course->id) }}"
                   class="btn-add d-inline-block mt-2">
                    + Buat Kuis
                </a>

            </div>

        @endforelse

        <!-- KEMBALI KE PILIHAN KURSUS -->
        <div class="history-back">
            <a href="{{ route('pengajar.kuis.courses') }}">
                ← Kembali ke Pilih Kursus
            </a>
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

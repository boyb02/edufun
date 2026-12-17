
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kuis - EduFun</title>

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
                <h2>Tambah Kuis 📝</h2>

                <p>
                    Buat evaluasi pembelajaran untuk mengukur pemahaman siswa.
                </p>
            </div>

        </div>

        <!-- INFORMASI KURSUS -->
        <div class="course-info">

            <small>KURSUS YANG DIPILIH</small>

            <h4>{{ $course->title }}</h4>

            <p class="mb-0">
                Kuis yang dibuat akan menjadi bagian dari kursus ini.
            </p>

        </div>

        <!-- PESAN VALIDASI -->
        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif

        <!-- FORM TAMBAH KUIS -->
        <div class="quiz-card">

            <div class="quiz-title mb-2">
                Informasi Kuis
            </div>

            <div class="quiz-description mb-4">
                Lengkapi informasi kuis sebelum menambahkan pertanyaan.
            </div>

            <form action="{{ route('pengajar.kuis.store', $course->id) }}"
                  method="POST">

                @csrf

                <!-- JUDUL KUIS -->
                <div class="instructor-form-group">

                    <label for="title">
                        Judul Kuis
                    </label>

                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Kuis Dasar HTML"
                           maxlength="255"
                           required>

                </div>

                <!-- DESKRIPSI -->
                <div class="instructor-form-group">

                    <label for="description">
                        Deskripsi Kuis
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="4"
                              placeholder="Tuliskan petunjuk atau deskripsi singkat kuis...">{{ old('description') }}</textarea>

                </div>

                <!-- DURASI -->
                <div class="instructor-form-group">

                    <label for="duration">
                        Durasi Pengerjaan (Menit)
                    </label>

                    <input type="number"
                           id="duration"
                           name="duration"
                           min="1"
                           value="{{ old('duration', 30) }}"
                           placeholder="Contoh: 30"
                           required>

                    <small>
                        Tentukan waktu yang diberikan kepada siswa untuk mengerjakan kuis.
                    </small>

                </div>

                <!-- NILAI KELULUSAN -->
                <div class="instructor-form-group">

                    <label for="passing_score">
                        Nilai Minimum Kelulusan
                    </label>

                    <input type="number"
                           id="passing_score"
                           name="passing_score"
                           min="0"
                           max="100"
                           value="{{ old('passing_score', 70) }}"
                           placeholder="Contoh: 70"
                           required>

                    <small>
                        Siswa dinyatakan lulus apabila memperoleh nilai minimal sesuai ketentuan.
                    </small>

                </div>

                <!-- INFORMASI STATUS -->
                <div class="instructor-publish-info">

                    <strong>Informasi Publikasi</strong>

                    <p>
                        Kuis akan disimpan sebagai Draft terlebih dahulu.
                        Tambahkan pertanyaan dan pilihan jawaban sebelum memublikasikan kuis.
                    </p>

                </div>

                <!-- TOMBOL -->
                <div class="instructor-form-actions">

                    <a href="{{ route('pengajar.kuis.index', $course->id) }}"
                       class="instructor-cancel-button">
                        Batal
                    </a>

                    <button type="submit"
                            class="instructor-save-button">
                        Simpan Kuis
                    </button>

                </div>

            </form>

        </div>

        <!-- KEMBALI -->
        <div class="history-back">

            <a href="{{ route('pengajar.kuis.index', $course->id) }}">
                ← Kembali ke Daftar Kuis
            </a>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

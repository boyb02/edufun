
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kuis - EduFun</title>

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

            <a href="{{ route('pengajar.kursus.index') }}">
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
            <button type="submit">Keluar</button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <h5>Panel Pengajar</h5>

            <div class="profile-name">
                {{ Auth::user()->name }}
            </div>
        </div>

        <!-- HEADING -->
        <div class="page-heading">
            <div>
                <h2>Edit Kuis</h2>
                <p>Perbarui informasi dan pengaturan kuis.</p>
            </div>
        </div>

        <!-- INFORMASI KURSUS -->
        <div class="course-info">
            <small>KURSUS YANG DIPILIH</small>
            <h4>{{ $course->title }}</h4>
        </div>

        <!-- NOTIFIKASI ERROR -->
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM EDIT KUIS -->
        <div class="quiz-form-card">

            <form action="{{ route('pengajar.kuis.update', $quiz->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="form-label">
                        Nama Kuis
                    </label>

                    <input type="text"
                           id="title"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $quiz->title) }}"
                           placeholder="Contoh: Kuis HTML Dasar"
                           required>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">
                        Deskripsi Kuis
                    </label>

                    <textarea id="description"
                              name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan deskripsi kuis...">{{ old('description', $quiz->description) }}</textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <label for="duration" class="form-label">
                            Durasi Pengerjaan (Menit)
                        </label>

                        <input type="number"
                               id="duration"
                               name="duration"
                               class="form-control"
                               min="1"
                               value="{{ old('duration', $quiz->duration) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="passing_score" class="form-label">
                            Nilai Kelulusan
                        </label>

                        <input type="number"
                               id="passing_score"
                               name="passing_score"
                               class="form-control"
                               min="0"
                               max="100"
                               value="{{ old('passing_score', $quiz->passing_score) }}"
                               required>
                    </div>

                </div>

                <div class="quiz-form-actions">

                    <a href="{{ route('pengajar.kuis.index', $course->id) }}"
                       class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-add">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>

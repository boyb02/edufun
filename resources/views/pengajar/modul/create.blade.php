
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Modul - EduFun</title>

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

            <a href="{{ route('pengajar.modul.courses') }}" class="sidebar-link active">
                <span>▤</span> Kelola Modul
            </a>

            <a href="{{ route('pengajar.kuis.courses') }}" class="sidebar-link">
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

        <header class="dashboard-topbar">

            <button type="button"
                    class="dashboard-menu-toggle"
                    id="dashboardMenuToggle"
                    aria-label="Buka menu">
                ☰
            </button>

            <h1>Tambah Modul</h1>

            <div class="dashboard-profile">

                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            <!-- HEADING -->
            <section class="dashboard-welcome">

                <h2>Tambah Materi Pembelajaran 📖</h2>

                <p>
                    Tambahkan materi baru untuk membantu siswa memahami
                    pembelajaran secara bertahap.
                </p>

            </section>

            <!-- INFORMASI KURSUS -->
            <div class="instructor-publish-info">

                <strong>Kursus yang dipilih</strong>

                <p>{{ $course->title }}</p>

                <small>
                    Modul yang dibuat akan dimasukkan ke dalam kursus ini.
                </small>

            </div>

            <!-- PESAN VALIDASI -->
            @if ($errors->any())

                <div class="settings-alert settings-error">

                    <strong>Terjadi kesalahan:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            <!-- FORM TAMBAH MODUL -->
            <div class="instructor-form-card">

                <div class="instructor-form-heading">

                    <h3>Informasi Modul</h3>

                    <p>
                        Lengkapi informasi dan isi materi pembelajaran.
                    </p>

                </div>

                <form action="{{ route('pengajar.modul.store', $course->id) }}"
                      method="POST">

                    @csrf

                    <!-- JUDUL -->
                    <div class="instructor-form-group">

                        <label for="title">Judul Modul</label>

                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title') }}"
                               placeholder="Contoh: Pengenalan HTML dan CSS"
                               required>

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="instructor-form-group">

                        <label for="description">Deskripsi Modul</label>

                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  placeholder="Tuliskan ringkasan materi modul...">{{ old('description') }}</textarea>

                    </div>

                    <!-- ISI MATERI -->
                    <div class="instructor-form-group">

                        <label for="content">Isi Materi Pembelajaran</label>

                        <textarea id="content"
                                  name="content"
                                  rows="12"
                                  placeholder="Tuliskan materi pembelajaran secara lengkap di sini..."
                                  required>{{ old('content') }}</textarea>

                        <small>
                            Materi ditulis dalam bentuk teks. Gunakan paragraf
                            dan susunan penjelasan yang mudah dipahami siswa.
                        </small>

                    </div>

                    <!-- DURASI -->
                    <div class="instructor-form-group">

                        <label for="duration">Estimasi Durasi (Menit)</label>

                        <input type="number"
                               id="duration"
                               name="duration"
                               min="1"
                               value="{{ old('duration', 15) }}"
                               placeholder="Contoh: 15"
                               required>

                    </div>

                    <!-- INFORMASI URUTAN MODUL -->
                    <div class="instructor-publish-info">

                        <strong>Informasi Modul</strong>

                        <p>
                            Urutan modul akan ditentukan secara otomatis
                            berdasarkan modul terakhir pada kursus ini.
                        </p>

                    </div>

                    <!-- TOMBOL -->
                    <div class="instructor-form-actions">

                        <a href="{{ route('pengajar.modul.index', $course->id) }}"
                           class="instructor-cancel-button">
                            Batal
                        </a>

                        <button type="submit"
                                class="instructor-save-button">
                            Simpan Modul
                        </button>

                    </div>

                </form>

            </div>

            <!-- KEMBALI -->
            <div class="history-back">

                <a href="{{ route('pengajar.modul.index', $course->id) }}">
                    ← Kembali ke Daftar Modul
                </a>

            </div>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

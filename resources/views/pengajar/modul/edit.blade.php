
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Modul - EduFun</title>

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

            <h1>Edit Modul</h1>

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

                <h2>Edit Materi Pembelajaran 📖</h2>

                <p>
                    Perbarui informasi dan isi materi pembelajaran.
                </p>

            </section>

            <!-- INFORMASI KURSUS -->
            <div class="instructor-publish-info">

                <strong>Kursus</strong>

                <p>{{ $course->title }}</p>

            </div>

            <!-- NOTIFIKASI ERROR -->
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

            <!-- FORM EDIT -->
            <div class="instructor-form-card">

                <div class="instructor-form-heading">

                    <h3>Edit Informasi Modul</h3>

                    <p>
                        Pastikan materi pembelajaran sudah sesuai.
                    </p>

                </div>

                <form action="{{ route('pengajar.modul.update', $module->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <!-- JUDUL -->
                    <div class="instructor-form-group">

                        <label for="title">Judul Modul</label>

                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $module->title) }}"
                               placeholder="Masukkan judul modul"
                               required>

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="instructor-form-group">

                        <label for="description">Deskripsi Modul</label>

                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  placeholder="Tuliskan ringkasan materi modul...">{{ old('description', $module->description) }}</textarea>

                    </div>

                    <!-- ISI MATERI -->
                    <div class="instructor-form-group">

                        <label for="content">Isi Materi Pembelajaran</label>

                        <textarea id="content"
                                  name="content"
                                  rows="12"
                                  placeholder="Tuliskan materi pembelajaran secara lengkap..."
                                  required>{{ old('content', $module->content) }}</textarea>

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
                               value="{{ old('duration', $module->duration) }}"
                               placeholder="Contoh: 15"
                               required>

                    </div>

                    <!-- INFORMASI URUTAN -->
                    <div class="instructor-publish-info">

                        <strong>Urutan Modul</strong>

                        <p>
                            Modul ini berada pada urutan ke-{{ $module->order }}.
                        </p>

                        <small>
                            Pengubahan urutan modul dapat dikembangkan
                            pada tahap berikutnya.
                        </small>

                    </div>

                    <!-- TOMBOL -->
                    <div class="instructor-form-actions">

                        <a href="{{ route('pengajar.modul.index', $course->id) }}"
                           class="instructor-cancel-button">
                            Batal
                        </a>

                        <button type="submit"
                                class="instructor-save-button">
                            Simpan Perubahan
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

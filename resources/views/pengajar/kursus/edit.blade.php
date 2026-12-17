
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Kursus - EduFun</title>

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

            <a href="{{ route('pengajar.kursus.index') }}" class="sidebar-link active">
                <span>▣</span> Kelola Kursus
            </a>

            <a href="#modul" class="sidebar-link">
                <span>▤</span> Kelola Modul
            </a>

            <a href="#kuis" class="sidebar-link">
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

            <h1>Edit Kursus</h1>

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

                <h2>Edit Informasi Kursus 📚</h2>

                <p>
                    Perbarui informasi kursus yang kamu kelola.
                </p>

            </section>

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
                    <h3>Informasi Kursus</h3>
                    <p>Pastikan informasi kursus sudah sesuai.</p>
                </div>

                <form action="{{ route('pengajar.kursus.update', $course->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <!-- NAMA KURSUS -->
                    <div class="instructor-form-group">

                        <label for="title">Nama Kursus</label>

                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $course->title) }}"
                               placeholder="Contoh: Belajar Web Development"
                               required>

                    </div>

                    <!-- KATEGORI DAN LEVEL -->
                    <div class="instructor-form-row">

                        <div class="instructor-form-group">

                            <label for="category_id">Kategori</label>

                            <select id="category_id"
                                    name="category_id"
                                    required>

                                <option value="">Pilih Kategori</option>

                                @foreach ($categories as $category)

                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="instructor-form-group">

                            <label for="level">Tingkat Kesulitan</label>

                            <select id="level" name="level" required>

                                <option value="Pemula"
                                    {{ old('level', $course->level) == 'Pemula' ? 'selected' : '' }}>
                                    Pemula
                                </option>

                                <option value="Menengah"
                                    {{ old('level', $course->level) == 'Menengah' ? 'selected' : '' }}>
                                    Menengah
                                </option>

                                <option value="Lanjutan"
                                    {{ old('level', $course->level) == 'Lanjutan' ? 'selected' : '' }}>
                                    Lanjutan
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="instructor-form-group">

                        <label for="description">Deskripsi Kursus</label>

                        <textarea id="description"
                                  name="description"
                                  rows="5"
                                  placeholder="Jelaskan materi yang akan dipelajari..."
                                  required>{{ old('description', $course->description) }}</textarea>

                    </div>

                    <!-- DURASI DAN HARGA -->
                    <div class="instructor-form-row">

                        <div class="instructor-form-group">

                            <label for="duration">Durasi (Menit)</label>

                            <input type="number"
                                   id="duration"
                                   name="duration"
                                   min="1"
                                   value="{{ old('duration', $course->duration) }}"
                                   required>

                        </div>

                        <div class="instructor-form-group">

                            <label for="price">Harga Kursus (Rp)</label>

                            <input type="number"
                                   id="price"
                                   name="price"
                                   min="0"
                                   value="{{ old('price', $course->price) }}"
                                   required>

                        </div>

                    </div>

                    <!-- BADGE -->
                    <div class="instructor-form-group">

                        <label for="badge">Label Kursus</label>

                        <select id="badge" name="badge">

                            <option value="">Tanpa Label</option>

                            <option value="Populer"
                                {{ old('badge', $course->badge) == 'Populer' ? 'selected' : '' }}>
                                Populer
                            </option>

                            <option value="Terbaru"
                                {{ old('badge', $course->badge) == 'Terbaru' ? 'selected' : '' }}>
                                Terbaru
                            </option>

                            <option value="Rekomendasi"
                                {{ old('badge', $course->badge) == 'Rekomendasi' ? 'selected' : '' }}>
                                Rekomendasi
                            </option>

                        </select>

                    </div>

                    <!-- INFORMASI PUBLIKASI -->
                    <div class="instructor-publish-info">

                        <strong>Informasi Publikasi</strong>

                        <p>
                            Status kursus saat ini:

                            <strong>
                                {{ $course->is_published ? 'Sudah Dipublikasikan' : 'Masih Draft' }}
                            </strong>
                        </p>

                        <small>
                            Pengaturan publikasi dapat dilakukan melalui tombol
                            publikasi pada halaman Kelola Kursus.
                        </small>

                    </div>

                    <!-- TOMBOL -->
                    <div class="instructor-form-actions">

                        <a href="{{ route('pengajar.kursus.index') }}"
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

            <div class="history-back">
                <a href="{{ route('pengajar.kursus.index') }}">
                    ← Kembali ke Kelola Kursus
                </a>
            </div>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

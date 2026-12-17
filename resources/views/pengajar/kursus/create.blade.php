
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kursus - EduFun</title>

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

            <h1>Tambah Kursus</h1>

            <div class="dashboard-profile">

                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            <section class="dashboard-welcome">
                <h2>Buat Kursus Baru 📚</h2>

                <p>
                    Lengkapi informasi kursus yang akan kamu ajarkan kepada siswa.
                </p>
            </section>

            <!-- FORM TAMBAH KURSUS -->
            <section class="instructor-form-card">

                <div class="instructor-form-heading">
                    <h2>Informasi Kursus</h2>
                    <p>Isi semua informasi yang diperlukan.</p>
                </div>

                @if ($errors->any())
                    <div class="settings-alert settings-error">
                        <strong>Periksa kembali data berikut:</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pengajar.kursus.store') }}"
                      method="POST">

                    @csrf

                    <!-- JUDUL -->
                    <div class="instructor-form-group">
                        <label for="title">Judul Kursus</label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Contoh: Belajar Web Development"
                            required
                        >
                    </div>

                    <!-- KATEGORI -->
                    <div class="instructor-form-group">
                        <label for="category_id">Kategori Kursus</label>

                        <select id="category_id"
                                name="category_id"
                                required>

                            <option value="">Pilih kategori kursus</option>

                            @foreach ($kategori as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ old('category_id') == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- DESKRIPSI -->
                    <div class="instructor-form-group">
                        <label for="description">Deskripsi Kursus</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Jelaskan materi dan tujuan pembelajaran kursus..."
                            required
                        >{{ old('description') }}</textarea>
                    </div>

                    <!-- TINGKAT DAN DURASI -->
                    <div class="instructor-form-row">

                        <div class="instructor-form-group">
                            <label for="level">Tingkat Kesulitan</label>

                            <select id="level" name="level" required>
                                <option value="">Pilih tingkat</option>

                                <option value="Pemula"
                                    {{ old('level') == 'Pemula' ? 'selected' : '' }}>
                                    Pemula
                                </option>

                                <option value="Menengah"
                                    {{ old('level') == 'Menengah' ? 'selected' : '' }}>
                                    Menengah
                                </option>

                                <option value="Lanjutan"
                                    {{ old('level') == 'Lanjutan' ? 'selected' : '' }}>
                                    Lanjutan
                                </option>
                            </select>
                        </div>

                        <div class="instructor-form-group">
                            <label for="duration">Durasi (Jam)</label>

                            <input
                                type="number"
                                id="duration"
                                name="duration"
                                min="1"
                                value="{{ old('duration') }}"
                                placeholder="Contoh: 10"
                                required
                            >
                        </div>

                    </div>

                    <!-- HARGA DAN BADGE -->
                    <div class="instructor-form-row">

                        <div class="instructor-form-group">
                            <label for="price">Harga Kursus (Rp)</label>

                            <input
                                type="number"
                                id="price"
                                name="price"
                                min="0"
                                step="1000"
                                value="{{ old('price', 0) }}"
                                placeholder="Contoh: 0"
                                required
                            >

                            <small>Masukkan 0 jika kursus gratis.</small>
                        </div>

                        <div class="instructor-form-group">
                            <label for="badge">Badge Kursus (Opsional)</label>

                            <input
                                type="text"
                                id="badge"
                                name="badge"
                                value="{{ old('badge') }}"
                                placeholder="Contoh: Populer atau Terbaru"
                            >
                        </div>

                    </div>

                    <!-- INFORMASI PUBLIKASI -->
                    <div class="instructor-publish-info">
                        <span>📝</span>

                        <div>
                            <strong>Status awal: Draft</strong>

                            <p>
                                Kursus tidak langsung ditampilkan kepada siswa.
                                Kamu dapat mempublikasikannya setelah materi siap.
                            </p>
                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="instructor-form-actions">

                        <a href="{{ route('pengajar.kursus.index') }}"
                           class="instructor-cancel-button">
                            Batal
                        </a>

                        <button type="submit"
                                class="settings-button instructor-save-button">
                            Simpan Kursus
                        </button>

                    </div>

                </form>

            </section>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

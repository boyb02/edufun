
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kursus - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="student-dashboard">

<div class="dashboard-layout">

    {{-- SIDEBAR --}}
    <aside class="student-sidebar" id="studentSidebar">

        <a href="{{ route('home') }}" class="dashboard-brand">
            ✦ EduFun
        </a>

        <nav class="sidebar-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route('dashboard') }}" class="sidebar-link">
                <span>▦</span>
                Dashboard
            </a>

            {{-- KELOLA KURSUS --}}
            <a href="{{ route('pengajar.kursus.index') }}" class="sidebar-link active">
                <span>▣</span>
                Kelola Kursus
            </a>

            {{-- KELOLA MODUL --}}
            <a href="{{ route('pengajar.modul.courses') }}" class="sidebar-link">
                <span>▤</span>
                Kelola Modul
            </a>

            {{-- KELOLA KUIS --}}
            <a href="{{ route('pengajar.kuis.courses') }}" class="sidebar-link">
                <span>✎</span>
                Kelola Kuis
            </a>

            {{-- DATA SISWA --}}
            <a href="{{ route('pengajar.siswa.index') }}" class="sidebar-link">
                <span>♙</span>
                Data Siswa
            </a>

            {{-- REKAP NILAI --}}
            <a href="{{ route('pengajar.rekap-nilai.index') }}" class="sidebar-link">
                <span>▤</span>
                Rekap Nilai
            </a>

        </nav>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>

    </aside>

    {{-- OVERLAY SIDEBAR MOBILE --}}
    <div
        class="dashboard-sidebar-overlay"
        id="dashboardSidebarOverlay">
    </div>

    {{-- KONTEN UTAMA --}}
    <main class="dashboard-main">

        {{-- TOPBAR --}}
        <header class="dashboard-topbar">

            {{-- HAMBURGER MOBILE --}}
            <button
                type="button"
                class="dashboard-menu-toggle"
                id="dashboardMenuToggle"
                aria-label="Buka menu"
                aria-expanded="false">
                ☰
            </button>

            <h1>Kelola Kursus</h1>

            <div class="dashboard-profile">

                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        {{-- ISI HALAMAN --}}
        <div class="dashboard-content">

            {{-- HEADING --}}
            <section class="dashboard-welcome">

                <h2>Kelola Kursus 📚</h2>

                <p>
                    Buat dan kelola kursus pembelajaran yang akan diberikan kepada siswa.
                </p>

            </section>

            {{-- NOTIFIKASI BERHASIL --}}
            @if (session('success'))
                <div class="settings-alert settings-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if (session('error'))
                <div class="settings-alert settings-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="settings-alert settings-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- HEADER DAFTAR KURSUS --}}
            <div class="instructor-course-toolbar">

                <div>
                    <h2>Daftar Kursus Saya</h2>
                    <p>Total {{ $kursus->count() }} kursus</p>
                </div>

                <a
                    href="{{ route('pengajar.kursus.create') }}"
                    class="settings-button instructor-add-button">
                    + Tambah Kursus
                </a>

            </div>

            {{-- DAFTAR KURSUS --}}
            <section class="instructor-course-list">

                @forelse ($kursus as $item)

                    <article class="instructor-course-card">

                        {{-- IKON KURSUS --}}
                        <div class="instructor-course-icon">
                            📚
                        </div>

                        {{-- INFORMASI KURSUS --}}
                        <div class="instructor-course-info">

                            <span class="instructor-category">
                                {{ $item->kategori }}
                            </span>

                            <h3>{{ $item->title }}</h3>

                            <p>
                                {{ Str::limit($item->description, 120) }}
                            </p>

                            <div class="instructor-course-meta">

                                <span>📊 {{ $item->level }}</span>

                                <span>⏱ {{ $item->duration }} jam</span>

                                <span>
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </span>

                            </div>

                        </div>

                        {{-- AKSI KURSUS --}}
                        <div class="instructor-course-actions">

                            {{-- STATUS --}}
                            @if ($item->is_published)
                                <span class="course-status published">
                                    Dipublikasikan
                                </span>
                            @else
                                <span class="course-status draft">
                                    Draft
                                </span>
                            @endif

                            {{-- EDIT --}}
                            <a
                                href="{{ route('pengajar.kursus.edit', $item->id) }}"
                                class="course-action-edit">
                                Edit
                            </a>

                            {{-- PUBLIKASI --}}
                            <form
                                action="{{ route('pengajar.kursus.publish', $item->id) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="course-action-publish">
                                    {{ $item->is_published ? 'Jadikan Draft' : 'Publikasikan' }}
                                </button>

                            </form>

                            {{-- HAPUS --}}
                            <form
                                action="{{ route('pengajar.kursus.destroy', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="course-action-delete">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </article>

                @empty

                    {{-- KONDISI BELUM ADA KURSUS --}}
                    <div class="history-empty">

                        <div>📚</div>

                        <h3>Belum Ada Kursus</h3>

                        <p>
                            Kamu belum membuat kursus pembelajaran.
                            Mulai buat kursus pertamamu sekarang!
                        </p>

                        <a
                            href="{{ route('pengajar.kursus.create') }}"
                            class="quiz-submit-button">
                            + Buat Kursus
                        </a>

                    </div>

                @endforelse

            </section>

            {{-- KEMBALI KE DASHBOARD --}}
            <div class="history-back">
                <a href="{{ route('dashboard') }}">
                    ← Kembali ke Dashboard
                </a>
            </div>

        </div>

    </main>

</div>

{{-- JAVASCRIPT UTAMA --}}
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

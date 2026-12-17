
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Modul - EduFun</title>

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

            <h1>Kelola Modul</h1>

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

                <h2>Kelola Modul Pembelajaran 📖</h2>

                <p>
                    Atur materi pembelajaran untuk setiap kursus yang kamu ajarkan.
                </p>

            </section>

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="settings-alert settings-success">
                    {{ session('success') }}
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

            <!-- INFORMASI KURSUS -->
            <div class="instructor-course-toolbar">

                <div>
                    <h2>{{ $course->title }}</h2>

                    <p>
                        Total {{ $modules->count() }} modul pembelajaran
                    </p>
                </div>

                <a href="{{ route('pengajar.modul.create', $course->id) }}"
                   class="settings-button instructor-add-button">
                    + Tambah Modul
                </a>

            </div>

            <!-- DAFTAR MODUL -->
            <section class="instructor-course-list">

                @forelse ($modules as $module)

                    <article class="instructor-course-card">

                        <div class="instructor-course-icon">
                            📖
                        </div>

                        <div class="instructor-course-info">

                            <span class="instructor-category">
                                Modul {{ $module->order }}
                            </span>

                            <h3>{{ $module->title }}</h3>

                            <p>
                                {{ $module->description ?: 'Belum ada deskripsi modul.' }}
                            </p>

                            <div class="instructor-course-meta">
                                <span>⏱ {{ $module->duration }} menit</span>
                            </div>

                        </div>

                        <div class="instructor-course-actions">

                            <a href="{{ route('pengajar.modul.edit', $module->id) }}"
                               class="course-action-edit">
                                Edit
                            </a>

                            <form action="{{ route('pengajar.modul.destroy', $module->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus modul ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="course-action-delete">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </article>

                @empty

                    <div class="history-empty">

                        <div>📖</div>

                        <h3>Belum Ada Modul</h3>

                        <p>
                            Kursus ini belum memiliki materi pembelajaran.
                            Tambahkan modul pertama untuk memulai.
                        </p>

                        <a href="{{ route('pengajar.modul.create', $course->id) }}"
                           class="quiz-submit-button">
                            + Tambah Modul
                        </a>

                    </div>

                @endforelse

            </section>

            <!-- KEMBALI -->
            <div class="history-back">
                <a href="{{ route('pengajar.modul.courses') }}">
                    ← Kembali ke Pilih Kursus
                </a>
            </div>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

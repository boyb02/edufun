
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Siswa - EduFun</title>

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

            <a href="{{ route('dashboard') }}" class="sidebar-link">
                ▦ Dashboard
            </a>

            <a href="{{ route('pengajar.kursus.index') }}" class="sidebar-link">
                ▣ Kelola Kursus
            </a>

            <a href="{{ route('pengajar.modul.courses') }}" class="sidebar-link">
                ▤ Kelola Modul
            </a>

            <a href="{{ route('pengajar.kuis.courses') }}" class="sidebar-link">
                ✎ Kelola Kuis
            </a>

            <a href="{{ route('pengajar.siswa.index') }}" class="sidebar-link active">
                ♙ Data Siswa
            </a>

            <a href="{{ route('pengajar.rekap-nilai.index') }}" class="sidebar-link">
                ▤ Rekap Nilai
            </a>

        </nav>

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

        <header class="dashboard-topbar">

            {{-- TOMBOL HAMBURGER --}}
            <button
                type="button"
                class="dashboard-menu-toggle"
                id="dashboardMenuToggle"
                aria-label="Buka menu"
                aria-expanded="false">
                ☰
            </button>

            <h1>Data Siswa</h1>

            <div class="dashboard-profile">

                <span>
                    Hai, {{ auth()->user()->name }}! 👋
                </span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            {{-- JUDUL HALAMAN --}}
            <div class="question-form-heading student-page-heading">

                <div>
                    <h2>Data Siswa EduFun 👨‍🎓</h2>
                    <p>Pantau siswa yang mengikuti kursus yang kamu kelola.</p>
                </div>

            </div>

            {{-- RINGKASAN DATA --}}
            <div class="student-summary-grid">

                <div class="student-summary-card">

                    <div class="student-summary-icon">
                        👨‍🎓
                    </div>

                    <div>
                        <p>Total Siswa</p>
                        <h2>{{ $totalStudents }}</h2>
                    </div>

                </div>

                <div class="student-summary-card">

                    <div class="student-summary-icon">
                        📚
                    </div>

                    <div>
                        <p>Total Pendaftaran</p>
                        <h2>{{ $totalEnrollments }}</h2>
                    </div>

                </div>

            </div>

            {{-- TABEL SISWA --}}
            <section class="student-data-card">

                <div class="student-data-heading">

                    <div>
                        <h3>Daftar Siswa</h3>
                        <p>Daftar siswa berdasarkan kursus yang diikuti.</p>
                    </div>

                    <div class="student-total-label">
                        {{ $totalEnrollments }} Pendaftaran
                    </div>

                </div>

                <div class="student-table-wrapper">

                    <table class="student-data-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Siswa</th>
                                <th>Email</th>
                                <th>Kursus</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($students as $index => $student)

                                <tr>

                                    <td class="student-number">
                                        {{ $index + 1 }}
                                    </td>

                                    {{-- NAMA SISWA --}}
                                    <td>
                                        <div class="student-name-cell">

                                            <div class="student-table-avatar">
                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                            </div>

                                            <strong>{{ $student->name }}</strong>

                                        </div>
                                    </td>

                                    {{-- EMAIL --}}
                                    <td>
                                        <span class="student-email-text">
                                            {{ $student->email }}
                                        </span>
                                    </td>

                                    {{-- KURSUS --}}
                                    <td>
                                        <span class="student-course-text">
                                            {{ $student->course_title }}
                                        </span>
                                    </td>

                                    {{-- STATUS --}}
                                    <td>

                                        <span class="student-status-badge
                                            {{ $student->status === 'aktif' ? 'status-active' : 'status-other' }}">

                                            {{ ucfirst($student->status) }}

                                        </span>

                                    </td>

                                    {{-- TANGGAL DAFTAR --}}
                                    <td>
                                        <span class="student-date-text">
                                            {{ $student->enrolled_at
                                                ? \Carbon\Carbon::parse($student->enrolled_at)->format('d M Y')
                                                : '-' }}
                                        </span>
                                    </td>

                                    {{-- AKSI --}}
                                    <td>

                                        <a href="{{ route('pengajar.siswa.show', [
                                            'studentId' => $student->student_id,
                                            'courseId' => $student->course_id
                                        ]) }}" class="student-detail-btn">

                                            Lihat Detail <span>→</span>

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="student-empty-state">

                                        <div>📭</div>

                                        <strong>Belum Ada Siswa</strong>

                                        <p>
                                            Belum ada siswa yang mendaftar pada kursusmu.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

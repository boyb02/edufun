
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rekap Nilai Siswa - EduFun</title>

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

            <a href="{{ route('pengajar.siswa.index') }}" class="sidebar-link">
                ♙ Data Siswa
            </a>

            <a href="{{ route('pengajar.rekap-nilai.index') }}" class="sidebar-link active">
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

            <h1>Rekap Nilai Siswa</h1>

            <div class="dashboard-profile">

                <span>Hai, {{ auth()->user()->name }}! 👋</span>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="dashboard-content">

            {{-- JUDUL HALAMAN --}}
            <div class="question-form-heading">

                <h2>Rekap Hasil Kuis 📊</h2>

                <p>
                    Pantau hasil dan perkembangan nilai kuis siswa
                    pada kursus yang kamu kelola.
                </p>

            </div>

            {{-- KARTU STATISTIK --}}
            <div class="result-summary-grid">

                <div class="result-summary-card">
                    <div class="result-summary-icon purple">👨‍🎓</div>

                    <div>
                        <p>Total Siswa</p>
                        <h2>{{ $totalStudents }}</h2>
                    </div>
                </div>

                <div class="result-summary-card">
                    <div class="result-summary-icon blue">📝</div>

                    <div>
                        <p>Total Percobaan</p>
                        <h2>{{ $totalAttempts }}</h2>
                    </div>
                </div>

                <div class="result-summary-card">
                    <div class="result-summary-icon green">🏆</div>

                    <div>
                        <p>Jumlah Kelulusan</p>
                        <h2>{{ $passedAttempts }}</h2>
                    </div>
                </div>

                <div class="result-summary-card">
                    <div class="result-summary-icon orange">📈</div>

                    <div>
                        <p>Rata-rata Nilai</p>
                        <h2>{{ $averageScore }}</h2>
                    </div>
                </div>

            </div>

            {{-- TABEL REKAP NILAI --}}
            <section class="result-data-card">

                <div class="result-data-heading">

                    <div>
                        <h3>Riwayat Pengerjaan Kuis</h3>

                        <p>
                            Seluruh riwayat percobaan kuis siswa pada kursusmu.
                        </p>
                    </div>

                </div>

                {{-- PENCARIAN DAN FILTER --}}
                <div class="result-filter-wrapper">

                    <div class="result-search-box">

                        <span>🔍</span>

                        <input
                            type="text"
                            id="searchResult"
                            placeholder="Cari nama atau email siswa..."
                        >

                    </div>

                    <select id="filterCourse" class="result-filter-select">

                        <option value="">Semua Kursus</option>

                        @foreach($courses as $courseTitle)
                            <option value="{{ strtolower($courseTitle) }}">
                                {{ $courseTitle }}
                            </option>
                        @endforeach

                    </select>

                    <select id="filterStatus" class="result-filter-select">

                        <option value="">Semua Status</option>
                        <option value="passed">Lulus</option>
                        <option value="failed">Belum Lulus</option>
                        <option value="pending">Belum Selesai</option>

                    </select>

                    <button
                        type="button"
                        id="resetResultFilter"
                        class="result-reset-btn">
                        ↻ Reset
                    </button>

                </div>

                {{-- INFORMASI JUMLAH DATA --}}
                <div class="result-filter-info">

                    Menampilkan
                    <strong id="resultCount">{{ $results->count() }}</strong>
                    dari
                    <strong>{{ $results->count() }}</strong>
                    riwayat pengerjaan kuis.

                </div>

                {{-- TABEL --}}
                <div class="result-table-wrapper">

                    <table class="result-data-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Siswa</th>
                                <th>Kursus</th>
                                <th>Nama Kuis</th>
                                <th>Nilai</th>
                                <th>Status</th>
                                <th>Tanggal Pengerjaan</th>
                            </tr>
                        </thead>

                        <tbody id="resultTableBody">

                            @forelse($results as $result)

                                @php
                                    if (!$result->completed_at) {
                                        $statusFilter = 'pending';
                                    } elseif ($result->is_passed) {
                                        $statusFilter = 'passed';
                                    } else {
                                        $statusFilter = 'failed';
                                    }
                                @endphp

                                <tr
                                    class="result-filter-row"
                                    data-student="{{ strtolower($result->student_name . ' ' . $result->student_email) }}"
                                    data-course="{{ strtolower($result->course_title) }}"
                                    data-status="{{ $statusFilter }}"
                                >

                                    <td class="result-row-number">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- NAMA SISWA --}}
                                    <td>

                                        <div class="result-student-name">

                                            <div class="result-student-avatar">
                                                {{ strtoupper(substr($result->student_name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <strong>{{ $result->student_name }}</strong>
                                                <span>{{ $result->student_email }}</span>
                                            </div>

                                        </div>

                                    </td>

                                    {{-- KURSUS --}}
                                    <td>
                                        {{ $result->course_title }}
                                    </td>

                                    {{-- NAMA KUIS --}}
                                    <td>
                                        {{ $result->quiz_title }}
                                    </td>

                                    {{-- NILAI --}}
                                    <td>

                                        @if($result->completed_at)

                                            <strong class="result-score">
                                                {{ $result->score }}
                                            </strong>

                                        @else

                                            <span class="result-not-finished">-</span>

                                        @endif

                                    </td>

                                    {{-- STATUS --}}
                                    <td>

                                        @if($statusFilter === 'pending')

                                            <span class="result-status pending">
                                                Belum Selesai
                                            </span>

                                        @elseif($statusFilter === 'passed')

                                            <span class="result-status passed">
                                                ✓ Lulus
                                            </span>

                                        @else

                                            <span class="result-status failed">
                                                Belum Lulus
                                            </span>

                                        @endif

                                    </td>

                                    {{-- TANGGAL --}}
                                    <td>

                                        {{ $result->completed_at
                                            ? \Carbon\Carbon::parse($result->completed_at)->format('d M Y, H:i')
                                            : '-' }}

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="result-empty-state">

                                        <div>📭</div>

                                        <strong>Belum Ada Hasil Kuis</strong>

                                        <p>
                                            Belum ada siswa yang mengerjakan
                                            kuis pada kursusmu.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                            {{-- HASIL PENCARIAN KOSONG --}}
                            <tr id="noFilterResult" style="display: none;">

                                <td colspan="7" class="result-empty-state">

                                    <div>🔍</div>

                                    <strong>Data Tidak Ditemukan</strong>

                                    <p>
                                        Coba ubah kata pencarian atau filter yang digunakan.
                                    </p>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

</div>

{{-- JAVASCRIPT UTAMA --}}
<script src="{{ asset('assets/js/script.js') }}"></script>

{{-- JAVASCRIPT PENCARIAN DAN FILTER REKAP NILAI --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchResult');
    const courseFilter = document.getElementById('filterCourse');
    const statusFilter = document.getElementById('filterStatus');
    const resetButton = document.getElementById('resetResultFilter');

    const rows = document.querySelectorAll('.result-filter-row');
    const resultCount = document.getElementById('resultCount');
    const noResult = document.getElementById('noFilterResult');

    if (!searchInput || !courseFilter || !statusFilter || !resetButton) {
        return;
    }

    function filterResults() {

        const searchValue = searchInput.value.trim().toLowerCase();
        const courseValue = courseFilter.value.toLowerCase();
        const statusValue = statusFilter.value;

        let visibleCount = 0;

        rows.forEach(function (row) {

            const student = row.dataset.student || '';
            const course = row.dataset.course || '';
            const status = row.dataset.status || '';

            const matchesSearch = student.includes(searchValue);
            const matchesCourse = !courseValue || course === courseValue;
            const matchesStatus = !statusValue || status === statusValue;

            const isVisible =
                matchesSearch && matchesCourse && matchesStatus;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {

                visibleCount++;

                const numberCell = row.querySelector('.result-row-number');

                if (numberCell) {
                    numberCell.textContent = visibleCount;
                }

            }

        });

        if (resultCount) {
            resultCount.textContent = visibleCount;
        }

        if (noResult) {
            noResult.style.display =
                rows.length > 0 && visibleCount === 0 ? '' : 'none';
        }

    }

    // Pencarian nama atau email siswa
    searchInput.addEventListener('input', filterResults);

    // Filter berdasarkan kursus
    courseFilter.addEventListener('change', filterResults);

    // Filter berdasarkan status
    statusFilter.addEventListener('change', filterResults);

    // Tombol reset
    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        courseFilter.value = '';
        statusFilter.value = '';

        filterResults();

    });

});
</script>

</body>
</html>

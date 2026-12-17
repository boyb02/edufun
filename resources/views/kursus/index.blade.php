
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Katalog Kursus - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="catalog-page">

    <!-- NAVBAR -->
    <header class="catalog-navbar">
        <a href="{{ route('home') }}" class="catalog-brand">
            ✦ EduFun
        </a>

        <nav class="catalog-nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('kursus.index') }}" class="active">Katalog Kursus</a>

            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}" class="catalog-nav-button">
                    Daftar
                </a>
            @endauth
        </nav>
    </header>

    <!-- HERO KATALOG -->
    <section class="catalog-hero">
        <div class="catalog-hero-content">

            <span class="catalog-label">✦ WAKTUNYA BELAJAR</span>

            <h1>
                Temukan Kursus yang
                <span>Seru untuk Dipelajari!</span>
            </h1>

            <p>
                Kembangkan kemampuan dan temukan ilmu baru
                bersama berbagai pilihan kursus EduFun.
            </p>

            <div class="catalog-search">
                <span>⌕</span>

                <input
                    type="text"
                    id="courseSearch"
                    placeholder="Cari kursus yang ingin kamu pelajari..."
                >

                <button type="button" id="searchCourseButton">
                    Cari Kursus
                </button>
            </div>
        </div>

        <div class="catalog-decoration catalog-decoration-one">📚</div>
        <div class="catalog-decoration catalog-decoration-two">🎓</div>
        <div class="catalog-decoration catalog-decoration-three">✨</div>
    </section>

    <!-- DAFTAR KURSUS -->
    <main class="catalog-container">

        <div class="catalog-heading">
            <div>
                <span class="catalog-small-label">PILIHAN PEMBELAJARAN</span>
                <h2>Jelajahi Semua Kursus</h2>
                <p>Temukan materi yang sesuai dengan minat dan tujuanmu.</p>
            </div>

            <div class="catalog-total">
                {{ $kursus->total() }} Kursus tersedia
            </div>
        </div>

        <!-- FILTER KATEGORI -->
        <div class="catalog-filters" id="catalogFilters">

            <button type="button"
                    class="catalog-filter active"
                    data-category="all">
                Semua Kursus
            </button>

            @foreach ($kategori as $item)
                <button type="button"
                        class="catalog-filter"
                        data-category="{{ $item->id }}">
                    {{ $item->icon }} {{ $item->name }}
                </button>
            @endforeach

        </div>

        <!-- GRID KURSUS -->
        <div class="catalog-grid" id="courseGrid">

            @forelse ($kursus as $item)

                <article class="catalog-card"
                         data-title="{{ strtolower($item->title) }}"
                         data-category="{{ $item->category_id }}">

                    <!-- GAMBAR KURSUS -->
                    <div class="catalog-card-image">

                        @if ($item->thumbnail)
                            <img
                                src="{{ asset('storage/' . $item->thumbnail) }}"
                                alt="{{ $item->title }}"
                            >
                        @else
                            <div class="catalog-placeholder">
                                <span>{{ $item->ikon_kategori ?? '📚' }}</span>
                            </div>
                        @endif

                        <span class="catalog-level">
                            {{ $item->level }}
                        </span>
                    </div>

                    <!-- INFORMASI KURSUS -->
                    <div class="catalog-card-content">

                        <span class="catalog-category">
                            {{ $item->kategori }}
                        </span>

                        <h3>{{ $item->title }}</h3>

                        <p class="catalog-description">
                            {{ $item->description }}
                        </p>

                        <!-- PENGAJAR DAN MATERI -->
                        <div class="catalog-course-info">

                            <span>
                                👨‍🏫 {{ $item->nama_pengajar }}
                            </span>

                            <span>
                                📚
                                {{ \Illuminate\Support\Facades\DB::table('modules')->where('course_id', $item->id)->count() }}
                                Materi
                            </span>

                        </div>

                        <!-- HARGA DAN DETAIL -->
                        <div class="catalog-card-bottom">

                            <div class="catalog-price">
                                Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('kursus.show', $item->slug) }}"
                               class="catalog-detail-button">
                                Lihat →
                            </a>

                        </div>

                    </div>
                </article>

            @empty

                <div class="catalog-empty">
                    <div>📚</div>
                    <h3>Belum ada kursus tersedia</h3>
                    <p>Kursus baru akan segera hadir.</p>
                </div>

            @endforelse

        </div>

        <!-- PESAN JIKA KURSUS TIDAK DITEMUKAN -->
        <div class="catalog-no-result" id="noCourseResult" hidden>
            <h3>Kursus tidak ditemukan</h3>
            <p>Coba gunakan kata kunci atau kategori lainnya.</p>
        </div>

        <!-- PAGINATION -->
        <div class="catalog-pagination">
            {{ $kursus->links() }}
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="catalog-footer">
        <a href="{{ route('home') }}">✦ EduFun</a>
        <p>Belajar lebih mudah, menyenangkan, dan penuh warna.</p>
        <span>© {{ date('Y') }} EduFun. All rights reserved.</span>
    </footer>

    <!-- FILTER DAN PENCARIAN -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const filterButtons = document.querySelectorAll('.catalog-filter');
            const courseCards = document.querySelectorAll('.catalog-card');
            const searchInput = document.getElementById('courseSearch');
            const searchButton = document.getElementById('searchCourseButton');
            const noResult = document.getElementById('noCourseResult');

            let selectedCategory = 'all';

            function filterCourses() {

                const keyword = searchInput.value
                    .toLowerCase()
                    .trim();

                let visibleCount = 0;

                courseCards.forEach(function (card) {

                    const category = String(card.dataset.category || '');
                    const title = (card.dataset.title || '').toLowerCase();
                    const content = card.textContent.toLowerCase();

                    const categoryMatch =
                        selectedCategory === 'all' ||
                        category === selectedCategory;

                    const searchMatch =
                        title.includes(keyword) ||
                        content.includes(keyword);

                    if (categoryMatch && searchMatch) {
                        card.style.display = '';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }

                });

                noResult.hidden = visibleCount !== 0;
            }

            // Klik filter kategori
            filterButtons.forEach(function (button) {

                button.addEventListener('click', function () {

                    filterButtons.forEach(function (item) {
                        item.classList.remove('active');
                    });

                    this.classList.add('active');

                    selectedCategory = String(this.dataset.category);

                    filterCourses();
                });

            });

            // Pencarian saat mengetik
            searchInput.addEventListener('input', filterCourses);

            // Tombol cari
            searchButton.addEventListener('click', filterCourses);

            // Pencarian dengan tombol Enter
            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    filterCourses();
                }
            });

        });
    </script>

</body>
</html>

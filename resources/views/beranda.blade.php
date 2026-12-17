
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="home-page">

    <!-- NAVBAR -->
    <nav class="home-navbar">

        <a href="{{ url('/') }}" class="home-brand">
            ✦ EduFun
        </a>

        <div class="home-nav-links">
            <a href="{{ url('/') }}" class="active">Beranda</a>
            <a href="#kategori">Jelajahi Kursus</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="nav-register">
                Daftar Gratis
            </a>
        </div>

        <button class="home-menu-toggle" id="menuToggle"
                type="button" aria-label="Buka menu">
            ☰
        </button>

    </nav>


    <!-- HERO SECTION -->
    <section class="home-hero">

        <div class="hero-content">

            <span class="hero-label">
                BELAJAR JADI SERU
            </span>

            <h1>
                Temukan cara baru<br>
                untuk berkembang!
            </h1>

            <p>
                Ribuan kelas online untuk mengasah kemampuanmu.
                Belajar kapan saja, dari mana saja.
            </p>

            <div class="hero-buttons">

                <a href="{{ route('register') }}" class="btn-primary-home">
                    Mulai Belajar
                </a>

                <a href="#kategori" class="btn-secondary-home">
                    Lihat Kelas
                </a>

            </div>

        </div>


        <!-- HERO ILLUSTRATION -->
        <div class="hero-visual">

            <div class="visual-grid">

                <div class="visual-item visual-book">
                    📚
                </div>

                <div class="visual-item visual-cap">
                    🎓
                </div>

                <div class="visual-item visual-rocket">
                    🚀
                </div>

            </div>

            <div class="student-count">
                ✦ 12.000 Pelajar
            </div>

        </div>

    </section>


    <!-- KATEGORI POPULER -->
    <section class="home-categories" id="kategori">

        <div class="section-container">

            <h2>Jelajahi kategori populer</h2>

            <div class="category-grid">

                <a href="{{ route('login') }}" class="category-card category-tech">
                    <span>💻</span>
                    <h3>Teknologi</h3>
                </a>

                <a href="{{ route('login') }}" class="category-card category-design">
                    <span>🎨</span>
                    <h3>Desain</h3>
                </a>

                <a href="{{ route('login') }}" class="category-card category-business">
                    <span>📈</span>
                    <h3>Bisnis</h3>
                </a>

                <a href="{{ route('login') }}" class="category-card category-language">
                    <span>🗣️</span>
                    <h3>Bahasa</h3>
                </a>

            </div>

            <p class="category-caption">
                Belajar sesuai minat, raih versi terbaik dirimu.
            </p>

        </div>

    </section>


    <!-- TENTANG KAMI -->
    <section class="home-about" id="tentang">

        <h2>Belajar lebih menyenangkan bersama EduFun</h2>

        <p>
            EduFun merupakan platform pembelajaran online
            yang membantu siapa saja mengembangkan kemampuan
            melalui berbagai kelas menarik.
        </p>

    </section>


    <!-- FOOTER -->
    <footer class="home-footer">
        © 2026 EduFun • Belajar lebih menyenangkan
    </footer>


    <script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

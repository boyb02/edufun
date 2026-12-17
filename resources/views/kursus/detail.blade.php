
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $kursus->title }} - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="course-page">

<div class="course-layout">

    <!-- SIDEBAR -->
    <aside class="course-sidebar">

        <a href="{{ route('home') }}" class="course-sidebar-brand">
            ✦ EduFun
            <small>Belajar jadi seru!</small>
        </a>

        <nav class="course-sidebar-menu">

            <a href="{{ route('home') }}" class="course-sidebar-link">
                <span>⌂</span> Beranda
            </a>

            @auth
                <a href="{{ route('dashboard') }}" class="course-sidebar-link">
                    <span>▣</span> Kursus Saya
                </a>
            @else
                <a href="{{ route('login') }}" class="course-sidebar-link">
                    <span>▣</span> Kursus Saya
                </a>
            @endauth

            <a href="{{ route('kursus.index') }}"
               class="course-sidebar-link active">
                <span>▦</span> Jelajahi Kursus
            </a>

            @auth
                <a href="{{ route('dashboard') }}"
                   class="course-sidebar-link">
                    <span>◷</span> Progres Belajar
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="course-sidebar-link">
                    <span>◷</span> Progres Belajar
                </a>
            @endauth

            <a href="#bantuan" class="course-sidebar-link">
                <span>▤</span> Pesan
            </a>

        </nav>

        <div class="course-sidebar-help" id="bantuan">
            <strong>Butuh bantuan?</strong>
            <p>Tim EduFun siap membantu.</p>
        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="course-main">

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="course-alert course-alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="course-alert course-alert-error">
                ! {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="course-alert course-alert-error">
                {{ $errors->first() }}
            </div>
        @endif


        <!-- HEADER -->
        <header class="course-page-header">

            <div>
                <h1>{{ $kursus->title }}</h1>
                <p>{{ $kursus->description }}</p>
            </div>

            <div class="course-user-avatar">
                @auth
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                @else
                    GU
                @endauth
            </div>

        </header>


        <!-- BANNER KURSUS -->
        <section class="course-banner">

            <div class="course-banner-content">

                <span class="course-banner-label">
                    {{ strtoupper($kursus->kategori) }}
                    • LEVEL {{ strtoupper($kursus->level) }}
                </span>

                <h2>Mulai perjalanan belajarmu!</h2>

                <p>
                    {{ $kursus->description }}
                </p>

                <div class="course-banner-rating">
                    ✦ {{ $kursus->badge ?: 'Kursus EduFun' }}
                </div>

            </div>

            <div class="course-banner-art">

                @if ($kursus->thumbnail)

                    <img
                        src="{{ asset('storage/' . $kursus->thumbnail) }}"
                        alt="{{ $kursus->title }}"
                    >

                @else

                    <div class="course-art-shape course-art-shape-one"></div>
                    <div class="course-art-shape course-art-shape-two"></div>

                @endif

            </div>

        </section>


        <!-- KONTEN DETAIL DAN HARGA -->
        <section class="course-detail-columns">

            <!-- TENTANG KURSUS -->
            <div class="course-about-card">

                <h2>Tentang kursus</h2>

                <p class="course-about-description">
                    {{ $kursus->description }}
                </p>

                <div class="course-about-divider"></div>

                <h3>Yang akan kamu pelajari</h3>

                <div class="course-objective-list">

                    @forelse ($modul as $item)

                        <div class="course-objective">
                            <span>✓</span>
                            <p>{{ $item->title }}</p>
                        </div>

                    @empty

                        <p>Materi pembelajaran akan segera tersedia.</p>

                    @endforelse

                </div>

            </div>


            <!-- KARTU HARGA -->
            <aside class="course-purchase-card">

                <div class="course-purchase-price">
                    Rp{{ number_format((float) $kursus->price, 0, ',', '.') }}
                </div>

                <p class="course-purchase-subtitle">
                    Akses kursus dan materi pembelajaran
                </p>


                <!-- TOMBOL PENDAFTARAN -->
                @auth

                    @if (auth()->user()->role === 'siswa')

                        @if ($sudahTerdaftar)

                            <a href="{{ route('learning.show', $kursus->slug) }}"
                                class="course-start-button">
                                Lanjutkan Belajar →
                            </a>

                            <p class="course-purchase-note">
                                ✓ Kamu sudah terdaftar pada kursus ini.
                            </p>

                        @else

                            <form
                                action="{{ route('kursus.daftar', $kursus->slug) }}"
                                method="POST"
                            >

                                @csrf

                                <button type="submit"
                                        class="course-start-button">
                                    Mulai Belajar Sekarang →
                                </button>

                            </form>

                            <p class="course-purchase-note">
                                Daftar sekarang untuk mulai belajar.
                            </p>

                        @endif

                    @else

                        <p class="course-purchase-note">
                            Akun pengajar tidak dapat mendaftar sebagai siswa.
                        </p>

                    @endif

                @else

                    <a href="{{ route('login') }}"
                       class="course-start-button">
                        Masuk untuk Mulai Belajar
                    </a>

                    <p class="course-purchase-note">
                        Silakan masuk menggunakan akun siswa untuk mendaftar.
                    </p>

                @endauth


                <!-- INFORMASI KURSUS -->
                <h3>Isi kursus</h3>

                <div class="course-includes">

                    <div>
                        <span>•</span>
                        {{ $modul->count() }} modul pembelajaran
                    </div>

                    <div>
                        <span>•</span>
                        {{ $kursus->duration }} menit materi
                    </div>

                    <div>
                        <span>•</span>
                        Level {{ $kursus->level }}
                    </div>

                    <div>
                        <span>•</span>
                        Pengajar: {{ $kursus->nama_pengajar }}
                    </div>

                    <div>
                        <span>•</span>
                        Materi pembelajaran EduFun
                    </div>

                </div>

            </aside>

        </section>

    </main>

</div>

</body>
</html>

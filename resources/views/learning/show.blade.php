
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ruang Belajar - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="learning-page">

<div class="learning-layout">

    <!-- SIDEBAR MATERI -->
    <aside class="learning-sidebar">

        <a href="{{ route('dashboard') }}" class="learning-brand">
            ✦ EduFun
        </a>

        <a href="{{ route('dashboard') }}" class="learning-back">
            ← Kembali ke Dashboard
        </a>

        <div class="learning-course-heading">
            <span>SEDANG DIPELAJARI</span>
            <h2>{{ $kursus->title }}</h2>

            <div class="learning-progress-info">
                <span>Progres Belajar</span>
                <strong>{{ $persentase }}%</strong>
            </div>

            <div class="learning-progress-track">
                <div @style(['width' => $persentase . '%'])></div>
            </div>

            <small>
                {{ $totalSelesai }} dari {{ $totalModul }} materi selesai
            </small>
        </div>

        <!-- TOMBOL KUIS -->
        <a href="{{ route('quizzes.index', ['slug' => $kursus->slug]) }}"
           class="learning-quiz-link">
            📝 Kerjakan Kuis
        </a>

        <div class="learning-module-heading">
            <h3>Daftar Materi</h3>
        </div>

        <nav class="learning-module-list">

            @forelse ($modul as $index => $item)

                <a href="#materi-{{ $item->id }}"
                   class="learning-module-item">

                    <span class="learning-module-number">
                        @if (in_array($item->id, $modulSelesai))
                            ✓
                        @else
                            {{ $index + 1 }}
                        @endif
                    </span>

                    <span class="learning-module-name">
                        {{ $item->title }}
                        <small>{{ $item->duration }} menit</small>
                    </span>

                </a>

            @empty

                <p class="learning-empty">
                    Belum ada materi tersedia.
                </p>

            @endforelse

        </nav>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="learning-main">

        <header class="learning-topbar">

            <div>
                <span>RUANG BELAJAR</span>
                <h1>{{ $kursus->title }}</h1>
            </div>

            <div class="learning-user">
                <div class="learning-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <span>{{ auth()->user()->name }}</span>
            </div>

        </header>


        <div class="learning-content">

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="learning-alert learning-alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="learning-alert learning-alert-error">
                    {{ session('error') }}
                </div>
            @endif


            <!-- SAMBUTAN -->
            <div class="learning-welcome">

                <span>✦ SELAMAT BELAJAR</span>

                <h2>Terus kembangkan kemampuanmu! 🚀</h2>

                <p>
                    Pelajari setiap materi secara bertahap
                    dan selesaikan kursus untuk meningkatkan kemampuanmu.
                </p>

            </div>


            <!-- DAFTAR ISI MATERI -->
            @forelse ($modul as $index => $item)

                <section class="learning-lesson-card"
                         id="materi-{{ $item->id }}">

                    <div class="learning-lesson-number">
                        MATERI {{ $index + 1 }}
                    </div>

                    <h2>{{ $item->title }}</h2>

                    <div class="learning-lesson-meta">

                        <span>⏱ {{ $item->duration }} menit</span>

                        @if (in_array($item->id, $modulSelesai))
                            <span class="learning-completed">
                                ✓ Selesai
                            </span>
                        @else
                            <span class="learning-not-completed">
                                Belum selesai
                            </span>
                        @endif

                    </div>


                    <!-- ISI MATERI PEMBELAJARAN -->
                    <div class="learning-lesson-body">

                        <div class="learning-lesson-icon">📖</div>

                        <h3>{{ $item->title }}</h3>

                        @if ($item->description)
                            <p class="learning-description">
                                {{ $item->description }}
                            </p>
                        @endif

                        <!-- PENJELASAN MATERI -->
                        <div class="learning-content-text">
                            {!! nl2br(e($item->content ?? 'Materi belum tersedia.')) !!}
                        </div>

                    </div>


                    <!-- TOMBOL SELESAI -->
                    <div class="learning-lesson-action">

                        @if (in_array($item->id, $modulSelesai))

                            <button type="button"
                                    class="learning-complete-button completed"
                                    disabled>
                                ✓ Materi Sudah Selesai
                            </button>

                        @else

                            <form
                                action="{{ route('learning.complete', [
                                    'slug' => $kursus->slug,
                                    'moduleId' => $item->id
                                ]) }}"
                                method="POST">

                                @csrf

                                <button type="submit"
                                        class="learning-complete-button">
                                    Tandai Selesai ✓
                                </button>

                            </form>

                        @endif

                    </div>


                    <!-- NAVIGASI MATERI -->
                    <div class="learning-navigation">

                        @if ($index > 0)

                            @php
                                $materiSebelumnya = $modul[$index - 1];
                            @endphp

                            <a href="#materi-{{ $materiSebelumnya->id }}"
                               class="learning-nav-button previous">

                                ← Materi Sebelumnya

                            </a>

                        @else

                            <span></span>

                        @endif


                        @if ($index < $modul->count() - 1)

                            @php
                                $materiBerikutnya = $modul[$index + 1];
                            @endphp

                            <a href="#materi-{{ $materiBerikutnya->id }}"
                               class="learning-nav-button next">

                                Materi Berikutnya →

                            </a>

                        @else

                            <span class="learning-finish-message">
                                🎉 Ini adalah materi terakhir!
                            </span>

                        @endif

                    </div>

                </section>

            @empty

                <div class="learning-empty-content">
                    <div>📚</div>
                    <h2>Materi belum tersedia</h2>
                    <p>
                        Pengajar belum menambahkan materi untuk kursus ini.
                    </p>
                </div>

            @endforelse

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>

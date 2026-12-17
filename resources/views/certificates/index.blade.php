
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sertifikat Saya - EduFun</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="quiz-page">

    <header class="quiz-header">
        <a href="{{ route('dashboard') }}" class="quiz-brand">
            <span class="quiz-brand-icon">E</span>
            <span>EduFun</span>
        </a>

        <span class="quiz-header-label">Sertifikat Saya</span>
    </header>

    <main class="quiz-container">

        <section class="history-heading">
            <span class="quiz-label">PENCAPAIAN BELAJAR</span>

            <h1>Sertifikat Saya 🏆</h1>

            <p>
                Kumpulan sertifikat dari kursus yang berhasil kamu selesaikan.
            </p>
        </section>

        <section class="certificate-summary">
            <div>
                <span>Total Sertifikat</span>
                <strong>{{ $sertifikat->count() }}</strong>
            </div>
        </section>

        <section class="certificate-list">

            <h2>Daftar Sertifikat</h2>

            @forelse ($sertifikat as $item)

                <article class="certificate-card">

                    <div class="certificate-icon">
                        🏆
                    </div>

                    <div class="certificate-info">

                        <span>SERTIFIKAT PENYELESAIAN KURSUS</span>

                        <h3>{{ $item->course_title }}</h3>

                        <p>
                            Nomor:
                            {{ $item->certificate_number }}
                        </p>

                        <p>
                            Diterbitkan:
                            {{ \Carbon\Carbon::parse($item->issued_at)->translatedFormat('d F Y') }}
                        </p>

                    </div>

                    <div class="certificate-action">

                        <a
                            href="{{ route('certificates.download', ['id' => $item->id]) }}"
                            class="certificate-download"
                        >
                            ↓ Unduh PDF
                        </a>

                    </div>

                </article>

            @empty

                <div class="history-empty">

                    <div>🎓</div>

                    <h3>Belum Ada Sertifikat</h3>

                    <p>
                        Selesaikan seluruh modul dan lulus kuis
                        untuk mendapatkan sertifikat pertamamu.
                    </p>

                    <a href="{{ route('kursus.index') }}"
                       class="quiz-submit-button">
                        Jelajahi Kursus
                    </a>

                </div>

            @endforelse

        </section>

        <div class="history-back">
            <a href="{{ route('dashboard') }}">
                ← Kembali ke Dashboard
            </a>
        </div>

    </main>

</body>
</html>

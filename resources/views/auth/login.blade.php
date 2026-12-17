
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="login-page">

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <section class="login-left">

        <div class="login-brand">
            ✦ EduFun
        </div>

        <div class="login-intro">

            <h1>
                Saatnya belajar<br>
                dan bertumbuh.
            </h1>

            <p>
                Satu akun untuk membuka banyak kesempatan baru.
            </p>

        </div>

        <div class="login-illustration">

            <div class="login-emoji">
                📚 🎨 💡 🚀
            </div>

            <h3>Belajar tanpa batas</h3>

            <p>
                Mulai perjalanan hebatmu bersama EduFun.
            </p>

        </div>

    </section>

    <!-- BAGIAN KANAN -->
    <section class="login-right">

        <div class="login-form">

            <h2>Selamat datang kembali!</h2>

            <p class="login-description">
                Masuk untuk melanjutkan proses belajarmu.
            </p>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="auth-alert alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger auth-alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                <!-- PILIH ROLE -->
                <div class="login-role-group">

                    <label class="login-role-title">
                        Masuk sebagai
                    </label>

                    <div class="login-role-options">

                        <!-- SISWA -->
                        <label class="login-role-card {{ old('role', 'siswa') === 'siswa' ? 'selected' : '' }}">

                            <input
                                type="radio"
                                name="role"
                                value="siswa"
                                {{ old('role', 'siswa') === 'siswa' ? 'checked' : '' }}
                                required
                            >

                            <span class="login-role-icon">🎓</span>

                            <strong>Siswa</strong>

                            <small>Mulai belajar</small>

                        </label>

                        <!-- PENGAJAR -->
                        <label class="login-role-card {{ old('role') === 'pengajar' ? 'selected' : '' }}">

                            <input
                                type="radio"
                                name="role"
                                value="pengajar"
                                {{ old('role') === 'pengajar' ? 'checked' : '' }}
                            >

                            <span class="login-role-icon">👨‍🏫</span>

                            <strong>Pengajar</strong>

                            <small>Kelola pembelajaran</small>

                        </label>

                    </div>

                </div>

                <!-- EMAIL -->
                <div>
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>

                <!-- PASSWORD -->
                <div>
                    <label for="password">Kata sandi</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <!-- LUPA PASSWORD -->
                <a href="#" class="forgot-password">
                    Lupa kata sandi?
                </a>

                <!-- TOMBOL LOGIN -->
                <button type="submit" class="btn-login">
                    Masuk ke Akun
                </button>

            </form>

            <!-- REGISTER -->
            <div class="login-register">

                Belum punya akun?

                <a href="{{ route('register') }}">
                    Daftar sekarang
                </a>

            </div>

        </div>

        <div class="login-copyright">
            © 2026 EduFun • Belajar lebih menyenangkan
        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const roleInputs = document.querySelectorAll('input[name="role"]');
    const roleCards = document.querySelectorAll('.login-role-card');

    function updateRoleSelection() {

        roleCards.forEach(function (card) {

            const radio = card.querySelector('input[name="role"]');

            card.classList.toggle('selected', radio.checked);

        });

    }

    roleInputs.forEach(function (input) {
        input.addEventListener('change', updateRoleSelection);
    });

    updateRoleSelection();

});
</script>

</body>
</html>

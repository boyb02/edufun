
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi - EduFun</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="register-page">

    <!-- HEADER REGISTRASI -->
    <header class="register-header">

        <div class="register-brand">
            ✦ EduFun
        </div>

        <h1>Buat akun dan mulai belajar!</h1>

        <p>
            Daftar gratis, temukan kelas yang kamu sukai.
        </p>

    </header>

    <!-- FORM REGISTRASI -->
    <main class="register-wrapper">

        <div class="register-card">

            <h2>Bergabung dengan EduFun</h2>

            <p class="register-description">
                Isi data berikut untuk membuat akun baru.
            </p>

            <!-- NOTIFIKASI ERROR -->
            @if ($errors->any())
                <div class="auth-alert alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('register.process') }}"
                method="POST"
                class="register-form"
            >

                @csrf

                <!-- PILIH JENIS AKUN -->
                <div class="register-role-group">

                    <label class="register-role-title">
                        Daftar sebagai
                    </label>

                    <div class="register-role-options">

                        <label class="register-role-card {{ old('role', 'siswa') === 'siswa' ? 'selected' : '' }}">

                            <input
                                type="radio"
                                name="role"
                                value="siswa"
                                {{ old('role', 'siswa') === 'siswa' ? 'checked' : '' }}
                                required
                            >

                            <span class="register-role-icon">🎓</span>

                            <strong>Siswa</strong>

                            <small>Ingin belajar</small>

                        </label>

                        <label class="register-role-card {{ old('role') === 'pengajar' ? 'selected' : '' }}">

                            <input
                                type="radio"
                                name="role"
                                value="pengajar"
                                {{ old('role') === 'pengajar' ? 'checked' : '' }}
                            >

                            <span class="register-role-icon">👨‍🏫</span>

                            <strong>Pengajar</strong>

                            <small>Ingin mengajar</small>

                        </label>

                    </div>

                </div>

                <!-- KODE UNDANGAN PENGAJAR -->
                <div
                    id="teacherCodeGroup"
                    class="teacher-code-group {{ old('role') === 'pengajar' ? 'is-visible' : '' }}"
                >

                    <label for="teacher_code">
                        Kode Undangan Pengajar
                    </label>

                    <input
                        type="password"
                        id="teacher_code"
                        name="teacher_code"
                        placeholder="Masukkan kode undangan pengajar"
                        autocomplete="off"
                    >

                    <small>
                        Masukkan kode undangan khusus untuk mendaftar sebagai pengajar.
                    </small>

                </div>

                <!-- NAMA -->
                <div>
                    <label for="name">Nama lengkap</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Nama lengkap kamu"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <!-- EMAIL -->
                <div>
                    <label for="email">Alamat email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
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
                        placeholder="Buat kata sandi"
                        required
                    >
                </div>

                <!-- KONFIRMASI PASSWORD -->
                <div>
                    <label for="password_confirmation">
                        Konfirmasi kata sandi
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        required
                    >
                </div>

                <!-- PERSETUJUAN -->
                <div class="register-agreement">

                    <input
                        type="checkbox"
                        id="agreement"
                        name="agreement"
                        value="1"
                        {{ old('agreement') ? 'checked' : '' }}
                        required
                    >

                    <label for="agreement">
                        Saya menyetujui Syarat & Ketentuan EduFun
                    </label>

                </div>

                <!-- TOMBOL -->
                <button type="submit" class="btn-register">
                    Buat Akun
                </button>

            </form>

        </div>

        <div class="register-footer">

            Sudah punya akun?

            <a href="{{ route('login') }}">
                Masuk
            </a>

        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const roleInputs = document.querySelectorAll('input[name="role"]');
            const teacherCodeGroup = document.getElementById('teacherCodeGroup');
            const teacherCodeInput = document.getElementById('teacher_code');
            const roleCards = document.querySelectorAll('.register-role-card');

            function updateRoleForm() {

                const selectedRole = document.querySelector(
                    'input[name="role"]:checked'
                );

                const isTeacher = selectedRole && selectedRole.value === 'pengajar';

                teacherCodeGroup.style.display = isTeacher ? 'block' : 'none';
                teacherCodeInput.required = isTeacher;

                roleCards.forEach(function (card) {
                    const radio = card.querySelector('input[name="role"]');
                    card.classList.toggle('selected', radio.checked);
                });

                if (!isTeacher) {
                    teacherCodeInput.value = '';
                }
            }

            roleInputs.forEach(function (input) {
                input.addEventListener('change', updateRoleForm);
            });

            updateRoleForm();

        });
    </script>

</body>
</html>

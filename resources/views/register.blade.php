<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register | FurnitureApik</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />

    <!-- Google Identity -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>

<body>
    <div class="login-box">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-icon" />
        <p class="subtitle">{{ __('Daftar untuk membuat akun baru') }}</p>

        <!-- Form register -->
        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <label for="fullname">Nama Lengkap</label>
            <input type="text" id="fullname" name="fullname" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required class="input-form-email">

            @if ($errors->has('email'))
                <p class="text-error">{{ $errors->first('email') }}</p>
            @endif

            <label for="username" class="label-uname">Username</label>
            <input type="text" id="username" name="username" required class="input-form-uname">

            @if ($errors->has('username'))
                <p class="text-error">{{ $errors->first('username') }}</p>
            @endif

            <label for="password" class="label-password">Kata Sandi</label>
            <input type="password" id="password" name="password" required>

            <!-- Password Rules UI -->
                <div class="password-rules-box">
                    <p class="rule" id="rule-length"> Minimal 8 karakter</p>
                    <p class="rule" id="rule-lower"> Mengandung huruf kecil</p>
                    <p class="rule" id="rule-upper"> Mengandung huruf besar</p>
                    <p class="rule" id="rule-number"> Mengandung angka</p>
                    <p class="rule" id="rule-symbol"> Mengandung simbol (@ # $ % ^ & * ( ) _ + - = { } [ ] ; : " ' < > ? / \ | , . !)</p>
                </div>

            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required class="input-form-confpw">

            @if ($errors->has('password'))
                <p class="text-error">{{ $errors->first('password') }}</p>
            @endif

            <div class="button-group">
                <button type="submit" class="btn register-btn">Daftar</button>
                <button type="button" class="btn login-btn" onclick="window.location.href='{{ route('login.page') }}'">Login</button>
            </div>
        </form>

        <div class="divider"><span>{{ __('atau') }}</span></div>

        <!-- Tombol Daftar dengan Google -->
        <a href="{{ route('google.redirect') }}" class="btn-google">
            <img src="https://developers.google.com/identity/images/g-logo.png">
        <span>Daftar dengan Google</span>
        </a>
    </div>

    <!-- SWEETALERT ERROR -->
    @if ($errors->any())
        <script>
            Swal.fire({
                title: "Validasi Gagal",
                html: `
                    <ul style="text-align:left">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                icon: "error",
                confirmButtonColor: "#d33",
            });
        </script>
    @endif

    <!-- SWEETALERT SUCCESS (Setelah Register) -->
    @if (session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                confirmButtonColor: "#3aaaf9",
            }).then(() => {
                window.location.href = "{{ route('login.page') }}";
            });
        </script>
    @endif
</body>

<script src="{{ asset('js/register.js') }}"></script>

</html>
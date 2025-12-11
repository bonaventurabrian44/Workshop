<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | FurnitureApik</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="login-box">

        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-icon" />

        <p class="subtitle">Login untuk melakukan pemesanan</p>

        <!-- FORM LOGIN BACKEND LARAVEL -->
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <input 
                type="text" 
                name="login" 
                placeholder="Masukkan email/username"
                value="{{ old('login') }}" 
                required
            />

            <input 
                type="password" 
                name="password" 
                placeholder="Masukkan kata sandi" 
                required
            />

            @if ($errors->has('loginError'))
                <p class="text-error" style="margin-top:-10px; margin-bottom:15px;">
                    {{ $errors->first('loginError') }}
                </p>
            @endif

            <div class="button-group">
                <button type="submit" class="btn login-btn">
                    Login
                </button>

                <button 
                    type="button" 
                    class="btn register-btn"
                    onclick="window.location.href='{{ route('register.page') }}'"
                >
                    Register
                </button>
            </div>
        </form>

        <div class="divider"><span>atau</span></div>

        <!-- GOOGLE LOGIN VIA SOCIALITE -->
        <a href="{{ route('google.redirect') }}" class="btn-google">
            <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Icon" />
            <span>Login dengan Google</span>
        </a>

    </div>

</body>
</html>

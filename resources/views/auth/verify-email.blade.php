<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 60px;
            background: #f8f9fa;
        }
        .box {
            background: white;
            max-width: 420px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn {
            background: #3aaaf9;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }
        .btn:hover {
            background: #2e8cd3;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Verifikasi Email Anda</h2>
    <p>Silakan cek email Anda untuk link verifikasi.</p>
    <p>Jika belum menerima email, Anda bisa meminta ulang dalam <span id="timer">60</span> detik.</p>

    <form id="resendForm" method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button id="resendBtn" type="submit" disabled>
            Kirim Ulang Email
        </button>
    </form>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <p style="color: red;">Terlalu banyak request. Coba lagi nanti.</p>
    @endif
</div>

<script>
    let timer = 60;
    const btn = document.getElementById("resendBtn");
    const timerLabel = document.getElementById("timer");

    function startCountdown() {
        btn.disabled = true; 
        timerLabel.textContent = timer;

        let interval = setInterval(() => {
            timer--;
            timerLabel.textContent = timer;

            if (timer <= 0) {
                clearInterval(interval);
                btn.disabled = false;      // tombol aktif kembali
                btn.innerText = "Kirim Ulang Email"; 
            }
        }, 1000);
    }

    // Jalankan countdown saat halaman dibuka
    startCountdown();

    // Saat user klik "Kirim Ulang" — restart countdown
    document.getElementById("resendForm").addEventListener("submit", function() {
        btn.disabled = true;
        timer = 60;
        startCountdown();
    });
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apps ElektroniKu</title>
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/style.css') }}">
</head>

<body>
    <header>
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
            @else
                <a href="javascript:void(0)" onclick="openModal('loginModal')">Log in</a>
                @if (Route::has('register'))
                    <a href="javascript:void(0)" onclick="openModal('registerModal')" class="btn-register">Register</a>
                @endif
            @endauth
        @endif
    </header>

    <main>
        <div class="icon-box">
            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                <line x1="2" y1="9" x2="22" y2="9"></line>
            </svg>
        </div>
        <h1>Selamat Datang di <span>Apps Elektronikku</span></h1>
        <p>
            Temukan kebutuhan Anda dengan mudah.
        </p>
        <div class="cta-group">
            <a href="{{ route('login') }}" class="btn-primary">Mulai Sekarang</a>
        </div>
    </main>

    {{-- Modal Login --}}
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('loginModal')">&times;</span>
            <h2>Login</h2>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">Login Now</button>
            </form>
        </div>
    </div>
    {{-- Modal Register  --}}
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('registerModal')">&times;</span>
            <h2>Daftar Akun</h2>
            <form action="/register" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" value="{{ old('password') }}" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn-submit">Register</button>
            </form>
        </div>
    </div>

    {{-- footer --}}
    <footer>
        &copy; {{ date('Y') }} Apps Elektronikku - Sistem untuk belajar
    </footer>
</body>

<script>
    // 1. Fungsi Dasar Buka/Tutup
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.style.display = "block";
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.style.display = "none";
    }

    // 2. Menutup modal jika klik di luar kotak (Overlay)
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }

    // 3. Logika Otomatis Buka Modal Saat Error (Di luar fungsi click)
    document.addEventListener("DOMContentLoaded", function() {
        // Jika ada error login (email/password salah)
        @if ($errors->has('email') || $errors->has('password'))
            openModal('loginModal');
        @endif

        // Jika ada error register (misal: konfirmasi password beda, email sudah ada)
        @if ($errors->has('name') || $errors->has('password_confirmation'))
            openModal('registerModal');
        @endif
    });
</script>

</html>

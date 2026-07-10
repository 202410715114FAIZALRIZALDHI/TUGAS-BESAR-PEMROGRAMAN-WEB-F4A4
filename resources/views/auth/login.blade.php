<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Kopi Kita Roastery</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        :root {
            --coffee-dark: #2c1810;
            --coffee-deep: #3d2817;
            --coffee-brown: #6f4e37;
            --coffee-soft: #b86b4a;
            --coffee-light: #ead6c8;
            --cream: #f8f3ee;
            --panel: #fffdf9;
            --border: #e8ded4;
            --text: #2b211b;
            --muted: #8b7768;
            --danger: #b91c1c;
        }

        * {
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
        }

        .login-visual {
            position: relative;
            overflow: hidden;
            padding: 52px;
            background:
                radial-gradient(circle at 20% 20%, rgba(184, 107, 74, 0.35), transparent 32%),
                radial-gradient(circle at 85% 80%, rgba(234, 214, 200, 0.14), transparent 30%),
                linear-gradient(145deg, #2c1810 0%, #3d2817 50%, #5a3527 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 13px;
            color: white;
            position: relative;
            z-index: 5;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            backdrop-filter: blur(10px);
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.04em;
            margin-bottom: 1px;
        }

        .brand-caption {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.58);
        }

        .visual-content {
            max-width: 610px;
            position: relative;
            z-index: 5;
        }

        .visual-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.08);
            border-radius: 999px;
            padding: 8px 14px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .visual-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(48px, 5vw, 78px);
            font-weight: 700;
            line-height: 0.98;
            letter-spacing: -0.04em;
            margin-bottom: 24px;
        }

        .visual-description {
            max-width: 520px;
            color: rgba(255, 255, 255, 0.68);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .feature-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(10px);
        }

        .feature-item i {
            color: #e8b795;
        }

        .visual-footer {
            position: relative;
            z-index: 5;
            color: rgba(255, 255, 255, 0.46);
            font-size: 12px;
        }

        .bean {
            position: absolute;
            border-radius: 55% 45% 55% 45%;
            background: rgba(255, 255, 255, 0.045);
            border: 1px solid rgba(255, 255, 255, 0.07);
            transform: rotate(35deg);
        }

        .bean::after {
            content: "";
            position: absolute;
            top: 12%;
            left: 47%;
            width: 5%;
            height: 76%;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
        }

        .bean-one {
            width: 270px;
            height: 180px;
            right: -75px;
            top: 90px;
        }

        .bean-two {
            width: 180px;
            height: 120px;
            left: -55px;
            bottom: 150px;
            transform: rotate(-25deg);
        }

        .bean-three {
            width: 120px;
            height: 82px;
            right: 130px;
            bottom: 40px;
            transform: rotate(15deg);
        }

        .login-section {
            min-height: 100vh;
            background: var(--panel);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            position: relative;
        }

        .login-card {
            width: 100%;
            max-width: 470px;
        }

        .mobile-brand {
            display: none;
            margin-bottom: 34px;
            align-items: center;
            gap: 12px;
            color: var(--coffee-dark);
        }

        .mobile-brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 14px;
            background: var(--coffee-light);
            color: var(--coffee-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .login-kicker {
            color: var(--coffee-soft);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .login-title {
            font-family: 'Cormorant Garamond', serif;
            color: var(--coffee-dark);
            font-size: 48px;
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -0.04em;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .status-alert {
            background: #dff2e3;
            color: #2f7a42;
            border: 1px solid #c8e7cf;
            border-radius: 13px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .error-alert {
            background: #fff1f1;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 13px;
            padding: 13px 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-label {
            color: var(--coffee-deep);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 16px;
            pointer-events: none;
        }

        .login-input {
            width: 100%;
            height: 50px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #fffaf4;
            padding: 12px 46px 12px 44px;
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: 0.2s ease;
        }

        .login-input::placeholder {
            color: #b6a79b;
        }

        .login-input:focus {
            border-color: var(--coffee-soft);
            background: white;
            box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.12);
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            color: var(--muted);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            background: var(--coffee-light);
            color: var(--coffee-dark);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .remember-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .remember-input {
            width: 16px;
            height: 16px;
            accent-color: var(--coffee-soft);
        }

        .remember-label {
            color: var(--muted);
            font-size: 13px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--coffee-soft);
            font-size: 13px;
            font-weight: 700;
        }

        .forgot-link:hover {
            color: var(--coffee-dark);
        }

        .btn-login {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--coffee-soft), #925037);
            color: white;
            font-size: 14px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: 0.22s ease;
            box-shadow: 0 10px 23px rgba(184, 107, 74, 0.24);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(184, 107, 74, 0.32);
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            color: var(--muted);
            font-size: 12px;
            margin: 27px 0;
        }

        .login-divider::before,
        .login-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .register-box {
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 17px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .register-link {
            color: var(--coffee-soft);
            font-weight: 800;
            margin-left: 4px;
        }

        .register-link:hover {
            color: var(--coffee-dark);
        }

        .role-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 20px;
            padding: 14px;
            border-radius: 13px;
            background: #fffaf4;
            border: 1px solid var(--border);
        }

        .role-note-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--coffee-light);
            color: var(--coffee-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .role-note-title {
            color: var(--coffee-dark);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .role-note-text {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.55;
            margin-bottom: 0;
        }

        @media (max-width: 991px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .login-visual {
                display: none;
            }

            .login-section {
                padding: 35px 22px;
            }

            .mobile-brand {
                display: flex;
            }
        }

        @media (max-width: 576px) {
            .login-section {
                align-items: flex-start;
                padding-top: 28px;
            }

            .login-title {
                font-size: 40px;
            }

            .form-options {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <section class="login-visual">

        <a href="/" class="brand">
            <div class="brand-icon">
                <i class="bi bi-cup-hot"></i>
            </div>

            <div>
                <div class="brand-name">
                    Kopi Kita Roastery
                </div>

                <div class="brand-caption">
                    Premium Coffee Marketplace
                </div>
            </div>
        </a>

        <div class="visual-content">

            <div class="visual-kicker">
                <i class="bi bi-stars"></i>
                Crafted Coffee Experience
            </div>

            <h1 class="visual-title">
                Good Coffee.<br>
                Better Moments.
            </h1>

            <p class="visual-description">
                Temukan kopi pilihan dari Roastery Terbaik, kelola produk dengan mudah,
                dan nikmati pengalaman marketplace kopi dalam satu platform.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <i class="bi bi-cup-hot"></i>
                    Premium Coffee
                </div>

                <div class="feature-item">
                    <i class="bi bi-shield-check"></i>
                    Secure Transaction
                </div>

                <div class="feature-item">
                    <i class="bi bi-truck"></i>
                    Order Tracking
                </div>
            </div>

        </div>

        <div class="visual-footer">
            © {{ date('Y') }} Kopi Kita Roastery. All rights reserved.
        </div>

        <div class="bean bean-one"></div>
        <div class="bean bean-two"></div>
        <div class="bean bean-three"></div>

    </section>

    <section class="login-section">

        <div class="login-card">

            <a href="/" class="mobile-brand">
                <div class="mobile-brand-icon">
                    <i class="bi bi-cup-hot"></i>
                </div>

                <div>
                    <div class="fw-bold" style="color: #2c1810;">
                        Kopi Kita Roastery
                    </div>

                    <div class="small text-muted">
                        Premium Coffee Marketplace
                    </div>
                </div>
            </a>

            <div class="login-kicker">
                Welcome Back
            </div>

            <h1 class="login-title">
                Login Account
            </h1>

            <p class="login-subtitle">
                Masukkan email dan password untuk melanjutkan ke dashboard akunmu.
            </p>

            @if(session('status'))
                <div class="status-alert">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-alert">
                    <div class="fw-bold mb-1">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Login gagal
                    </div>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">
                        Alamat Email
                    </label>

                    <div class="input-wrap">
                        <i class="bi bi-envelope input-icon"></i>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="login-input"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="login-input"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            title="Tampilkan password"
                        >
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">

                    <div class="remember-wrap">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="remember-input"
                        >

                        <label for="remember_me" class="remember-label">
                            Ingat saya
                        </label>
                    </div>

                    @if(Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="forgot-link"
                        >
                            Lupa password?
                        </a>
                    @endif

                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login to Account
                </button>

            </form>

            @if(Route::has('register'))

                <div class="login-divider">
                    Belum punya akun?
                </div>

                <div class="register-box">
                    Buat akun untuk mulai berbelanja atau menjual kopi.

                    <a href="{{ route('register') }}" class="register-link">
                        Register
                    </a>
                </div>

            @endif

            <div class="role-note">
                <div class="role-note-icon">
                    <i class="bi bi-person-check"></i>
                </div>

                <div>
                    <div class="role-note-title">
                        Login otomatis sesuai role
                    </div>

                    <p class="role-note-text">
                        Buyer, seller, dan admin akan diarahkan ke dashboard masing-masing setelah berhasil login.
                    </p>
                </div>
            </div>

        </div>

    </section>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');
    const passwordIcon = document.getElementById('passwordIcon');

    passwordToggle.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        passwordIcon.classList.toggle('bi-eye', !isPassword);
        passwordIcon.classList.toggle('bi-eye-slash', isPassword);

        passwordToggle.title = isPassword
            ? 'Sembunyikan password'
            : 'Tampilkan password';
    });
</script>

</body>
</html>
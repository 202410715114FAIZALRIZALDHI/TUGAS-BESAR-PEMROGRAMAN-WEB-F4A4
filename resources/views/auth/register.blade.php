
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Kopi Kita Roastery</title>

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

        .register-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
        }

        .register-visual {
            position: relative;
            overflow: hidden;
            padding: 52px;
            color: white;
            background:
                radial-gradient(
                    circle at 20% 18%,
                    rgba(184, 107, 74, 0.34),
                    transparent 32%
                ),
                radial-gradient(
                    circle at 85% 82%,
                    rgba(234, 214, 200, 0.12),
                    transparent 30%
                ),
                linear-gradient(
                    145deg,
                    #2c1810 0%,
                    #3d2817 52%,
                    #5a3527 100%
                );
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
            color: rgba(255, 255, 255, 0.58);
            font-size: 12px;
        }

        .visual-content {
            max-width: 590px;
            position: relative;
            z-index: 5;
            transform: translateY(-55px);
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
            font-size: clamp(48px, 5vw, 76px);
            font-weight: 700;
            line-height: 0.98;
            letter-spacing: -0.04em;
            margin-bottom: 24px;
        }

        .visual-description {
            max-width: 500px;
            color: rgba(255, 255, 255, 0.67);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .benefit-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 13px;
            font-weight: 600;
        }

        .benefit-icon {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #e8b795;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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
            width: 250px;
            height: 170px;
            right: -70px;
            top: 110px;
        }

        .bean-two {
            width: 180px;
            height: 120px;
            left: -60px;
            bottom: 140px;
            transform: rotate(-25deg);
        }

        .bean-three {
            width: 110px;
            height: 75px;
            right: 100px;
            bottom: 35px;
            transform: rotate(18deg);
        }

        .register-section {
            min-height: 100vh;
            background: var(--panel);
            padding: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            width: 100%;
            max-width: 540px;
        }

        .mobile-brand {
            display: none;
            margin-bottom: 30px;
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

        .register-kicker {
            color: var(--coffee-soft);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .register-title {
            font-family: 'Cormorant Garamond', serif;
            color: var(--coffee-dark);
            font-size: 47px;
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -0.04em;
            margin-bottom: 10px;
        }

        .register-subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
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
            margin-bottom: 17px;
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

        .register-input {
            width: 100%;
            height: 49px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #fffaf4;
            padding: 12px 46px 12px 44px;
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: 0.2s ease;
        }

        .register-input::placeholder {
            color: #b6a79b;
        }

        .register-input:focus {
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

        .role-title {
            color: var(--coffee-deep);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .role-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 19px;
        }

        .role-option {
            position: relative;
        }

        .role-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .role-card {
            width: 100%;
            min-height: 105px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: #fffaf4;
            padding: 15px;
            cursor: pointer;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            transition: 0.2s ease;
        }

        .role-card:hover {
            border-color: var(--coffee-soft);
            transform: translateY(-2px);
        }

        .role-option input:checked + .role-card {
            border-color: var(--coffee-soft);
            background: #f7e9de;
            box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.11);
        }

        .role-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--coffee-light);
            color: var(--coffee-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .role-name {
            color: var(--coffee-dark);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .role-description {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
            margin-bottom: 0;
        }

        .btn-register {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(
                135deg,
                var(--coffee-soft),
                #925037
            );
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

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(184, 107, 74, 0.32);
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            color: var(--muted);
            font-size: 12px;
            margin: 25px 0;
        }

        .login-divider::before,
        .login-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .login-box {
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 16px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .login-link {
            color: var(--coffee-soft);
            font-weight: 800;
            margin-left: 4px;
        }

        .login-link:hover {
            color: var(--coffee-dark);
        }

        .terms-note {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
            margin-top: 15px;
        }

        @media (max-height: 800px) and (min-width: 992px) {
            .visual-content {
                transform: translateY(-25px);
            }

            .register-visual {
                padding-top: 38px;
                padding-bottom: 38px;
            }
        }

        @media (max-width: 991px) {
            .register-page {
                grid-template-columns: 1fr;
            }

            .register-visual {
                display: none;
            }

            .register-section {
                padding: 35px 22px;
            }

            .mobile-brand {
                display: flex;
            }

            .visual-content {
                transform: none;
            }
        }

        @media (max-width: 576px) {
            .register-section {
                align-items: flex-start;
                padding-top: 26px;
            }

            .register-title {
                font-size: 39px;
            }

            .role-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="register-page">

    <section class="register-visual">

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
                Start Your Coffee Journey
            </div>

            <h1 class="visual-title">
                Join Our<br>
                Coffee Community.
            </h1>

            <p class="visual-description">
                Buat akun sebagai buyer untuk menemukan kopi terbaik,
                atau bergabung sebagai seller dan mulai menjual produk kopimu.
            </p>

            <div class="benefit-list">

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="bi bi-bag-check"></i>
                    </div>

                    Belanja kopi dari berbagai seller terpercaya
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="bi bi-shop"></i>
                    </div>

                    Kelola produk dan pesanan dengan mudah
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    Sistem transaksi dan pembayaran yang aman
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

    <section class="register-section">

        <div class="register-card">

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

            <div class="register-kicker">
                Create Account
            </div>

            <h1 class="register-title">
                Register Account
            </h1>

            <p class="register-subtitle">
                Lengkapi data di bawah untuk membuat akun baru.
            </p>

            @if($errors->any())
                <div class="error-alert">
                    <div class="fw-bold mb-1">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Registrasi gagal
                    </div>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <div class="input-wrap">
                        <i class="bi bi-person input-icon"></i>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            class="register-input"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                            autofocus
                            autocomplete="name"
                        >
                    </div>
                </div>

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
                            class="register-input"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email"
                            required
                            autocomplete="username"
                        >
                    </div>
                </div>

                <div class="role-title">
                    Pilih Jenis Akun
                </div>

                <div class="role-options">

                    <div class="role-option">
                        <input
                            id="role_buyer"
                            type="radio"
                            name="role"
                            value="buyer"
                            {{ old('role', 'buyer') === 'buyer' ? 'checked' : '' }}
                            required
                        >

                        <label for="role_buyer" class="role-card">
                            <div class="role-icon">
                                <i class="bi bi-bag"></i>
                            </div>

                            <div>
                                <div class="role-name">
                                    Buyer
                                </div>

                                <p class="role-description">
                                    Cari produk, masukkan ke keranjang,
                                    checkout, dan kelola pesanan.
                                </p>
                            </div>
                        </label>
                    </div>

                    <div class="role-option">
                        <input
                            id="role_seller"
                            type="radio"
                            name="role"
                            value="seller"
                            {{ old('role') === 'seller' ? 'checked' : '' }}
                            required
                        >

                        <label for="role_seller" class="role-card">
                            <div class="role-icon">
                                <i class="bi bi-shop"></i>
                            </div>

                            <div>
                                <div class="role-name">
                                    Seller
                                </div>

                                <p class="role-description">
                                    Tambah produk, kelola stok,
                                    pesanan, dan pembayaran buyer.
                                </p>
                            </div>
                        </label>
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
                            class="register-input"
                            placeholder="Minimal 8 karakter"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="password"
                            title="Tampilkan password"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>

                    <div class="input-wrap">
                        <i class="bi bi-shield-lock input-icon"></i>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="register-input"
                            placeholder="Ulangi password"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="password_confirmation"
                            title="Tampilkan password"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <i class="bi bi-person-plus"></i>
                    Create Account
                </button>

                <p class="terms-note">
                    Dengan membuat akun, kamu menyetujui penggunaan platform
                    Kopi Kita Roastery sesuai jenis akun yang dipilih.
                </p>

            </form>

            <div class="login-divider">
                Sudah punya akun?
            </div>

            <div class="login-box">
                Masuk menggunakan akun yang sudah terdaftar.

                <a href="{{ route('login') }}" class="login-link">
                    Login
                </a>
            </div>

        </div>

    </section>

</div>

<script>
    const passwordToggles = document.querySelectorAll('.password-toggle');

    passwordToggles.forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !isPassword);
            icon.classList.toggle('bi-eye-slash', isPassword);

            this.title = isPassword
                ? 'Sembunyikan password'
                : 'Tampilkan password';
        });
    });
</script>

</body>
</html>
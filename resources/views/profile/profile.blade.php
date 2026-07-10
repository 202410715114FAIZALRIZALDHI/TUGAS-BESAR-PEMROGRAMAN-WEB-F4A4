@extends(Auth::user()->role === 'seller' ? 'layouts.seller' : 'layouts.buyer')

@section('body-class', 'bg-pattern min-h-screen')

@php
    $isSeller = Auth::user()->role === 'seller';

    $roleName = $isSeller
        ? 'Seller Account'
        : 'Cust Account';

    $accountType = $isSeller
        ? 'Coffee Seller'
        : 'Coffee Buyer';

    $dashboardUrl = $isSeller
        ? '/seller/dashboard'
        : '/buyer/dashboard';

    $description = $isSeller
        ? 'Kelola informasi dan keamanan akun kamu Kopi Kita Roastery.'
        : 'Kelola informasi dan keamanan akun kamu di Kopi Kita Roastery.';
@endphp

@push('styles')
<style>
    .profile-page {
        max-width: 1120px;
        margin: 0 auto;
        padding: 38px 18px 60px;
        position: relative;
        z-index: 10;
    }

    .profile-heading {
        margin-bottom: 28px;
    }

    .profile-kicker {
        color: #b86b4a;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .profile-title {
        font-size: 42px;
        font-weight: 800;
        letter-spacing: -.04em;
        line-height: 1.05;
        color: #2c1810;
        margin-bottom: 8px;
    }

    .profile-subtitle {
        color: #8b7768;
        font-size: 15px;
        margin-bottom: 0;
    }

    .profile-summary {
        background: linear-gradient(135deg, #3d2817 0%, #2c1810 100%);
        color: white;
        border-radius: 22px;
        padding: 26px;
        box-shadow: 0 18px 38px rgba(44, 24, 16, .18);
        position: sticky;
        top: 95px;
    }

    .profile-avatar-large {
        width: 82px;
        height: 82px;
        border-radius: 24px;
        background: linear-gradient(135deg, #b86b4a, #8b5a3c);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .profile-user-name {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .profile-user-email {
        color: rgba(255, 255, 255, .65);
        font-size: 14px;
        margin-bottom: 20px;
        word-break: break-word;
    }

    .profile-role {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 999px;
        padding: 7px 13px;
        font-size: 12px;
        font-weight: 700;
    }

    .profile-summary-divider {
        border-color: rgba(255, 255, 255, .15);
        margin: 26px 0;
    }

    .profile-summary-item {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 18px;
    }

    .profile-summary-item:last-child {
        margin-bottom: 0;
    }

    .profile-summary-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .profile-summary-label {
        font-size: 10px;
        color: rgba(255, 255, 255, .52);
        letter-spacing: .06em;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .profile-summary-value {
        font-size: 14px;
        font-weight: 600;
    }

    .profile-back {
        margin-top: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        border: 1px solid rgba(255, 255, 255, .18);
        color: white;
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .profile-back:hover {
        background: rgba(255, 255, 255, .1);
        color: white;
    }

    .profile-card {
        background: #fffdf9;
        border: 1px solid #e8ded4;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 12px 28px rgba(44, 24, 16, .06);
        margin-bottom: 22px;
    }

    .profile-card-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e8ded4;
    }

    .profile-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #f3e6dc;
        color: #6f4e37;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .profile-card-title {
        font-size: 22px;
        font-weight: 800;
        color: #2c1810;
        margin-bottom: 3px;
    }

    .profile-card-description {
        color: #8b7768;
        font-size: 13px;
        margin-bottom: 0;
    }

    .profile-label {
        color: #3d2817;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .profile-input {
        width: 100%;
        border: 1px solid #e8ded4;
        border-radius: 13px;
        padding: 12px 14px;
        background: #fffaf4;
        color: #2c1810;
        font-size: 14px;
        outline: none;
        transition: .2s ease;
    }

    .profile-input:focus {
        border-color: #b86b4a;
        box-shadow: 0 0 0 4px rgba(184, 107, 74, .13);
    }

    .profile-error {
        color: #b91c1c;
        font-size: 12px;
        margin-top: 6px;
    }

    .profile-alert-success {
        background: #dff2e3;
        color: #2f7a42;
        border: 1px solid #c8e7cf;
        border-radius: 13px;
        padding: 12px 15px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .btn-profile-primary {
        background: linear-gradient(135deg, #b86b4a, #9e5a3d);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 11px 19px;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s ease;
        box-shadow: 0 5px 15px rgba(184, 107, 74, .22);
    }

    .btn-profile-primary:hover {
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(184, 107, 74, .3);
    }

    .seller-notice {
        background: #f8f3ee;
        border: 1px solid #e8ded4;
        border-radius: 15px;
        padding: 18px;
        display: flex;
        gap: 13px;
        align-items: flex-start;
    }

    .seller-notice-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #ead6c8;
        color: #6f4e37;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .seller-notice-title {
        color: #2c1810;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .seller-notice-text {
        color: #8b7768;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 0;
    }

    .danger-zone {
        background: #fff9f9;
        border-color: #f3cccc;
    }

    .danger-zone .profile-card-icon {
        background: #fee2e2;
        color: #991b1b;
    }

    .danger-note {
        background: #fff1f1;
        border: 1px solid #f3cccc;
        color: #8b4a4a;
        border-radius: 13px;
        padding: 14px;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .btn-profile-danger {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-radius: 12px;
        padding: 11px 19px;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-profile-danger:hover {
        background: #fecaca;
        color: #7f1d1d;
    }

    @media (max-width: 991px) {
        .profile-summary {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .profile-page {
            padding: 24px 0 50px;
        }

        .profile-title {
            font-size: 34px;
        }

        .profile-card {
            padding: 19px;
        }

        .btn-profile-primary,
        .btn-profile-danger {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="profile-page">

    <div class="profile-heading">
        <div class="profile-kicker">
            {{ $roleName }}
        </div>

        <h1 class="profile-title">
            My Profile
        </h1>

        <p class="profile-subtitle">
            {{ $description }}
        </p>
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="profile-summary">

                <div class="profile-avatar-large">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>

                <div class="profile-user-name">
                    {{ Auth::user()->name }}
                </div>

                <div class="profile-user-email">
                    {{ Auth::user()->email }}
                </div>

                <div class="profile-role">
                    <i class="bi bi-person-badge"></i>
                    {{ $roleName }}
                </div>

                <hr class="profile-summary-divider">

                <div class="profile-summary-item">
                    <div class="profile-summary-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>
                        <div class="profile-summary-label">
                            Member Since
                        </div>

                        <div class="profile-summary-value">
                            {{ Auth::user()->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>

                <div class="profile-summary-item">
                    <div class="profile-summary-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <div class="profile-summary-label">
                            Account Status
                        </div>

                        <div class="profile-summary-value">
                            Active
                        </div>
                    </div>
                </div>

                <div class="profile-summary-item">
                    <div class="profile-summary-icon">
                        <i class="{{ $isSeller ? 'bi bi-shop' : 'bi bi-bag-check' }}"></i>
                    </div>

                    <div>
                        <div class="profile-summary-label">
                            Account Type
                        </div>

                        <div class="profile-summary-value">
                            {{ $accountType }}
                        </div>
                    </div>
                </div>

                <a href="{{ $dashboardUrl }}" class="profile-back">
                    <i class="bi bi-arrow-left"></i>
                    Back to Dashboard
                </a>

            </div>
        </div>

        <div class="col-lg-8">

            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <div>
                        <h2 class="profile-card-title">
                            Profile Information
                        </h2>

                        <p class="profile-card-description">
                            Perbarui nama dan alamat email akun.
                        </p>
                    </div>
                </div>

                @if(session('status') === 'profile-updated')
                    <div class="profile-alert-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Informasi profil berhasil diperbarui.
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="profile-label">
                            Nama Lengkap
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="profile-input"
                            value="{{ old('name', Auth::user()->name) }}"
                            required
                            autofocus
                            autocomplete="name"
                        >

                        @error('name')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="profile-label">
                            Alamat Email
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="profile-input"
                            value="{{ old('email', Auth::user()->email) }}"
                            required
                            autocomplete="username"
                        >

                        @error('email')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-profile-primary">
                        <i class="bi bi-save"></i>
                        Save Profile
                    </button>
                </form>
            </div>

            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon">
                        <i class="bi bi-lock"></i>
                    </div>

                    <div>
                        <h2 class="profile-card-title">
                            Update Password
                        </h2>

                        <p class="profile-card-description">
                            Gunakan password kuat untuk menjaga keamanan akun.
                        </p>
                    </div>
                </div>

                @if(session('status') === 'password-updated')
                    <div class="profile-alert-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Password berhasil diperbarui.
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="profile-label">
                            Password Saat Ini
                        </label>

                        <input
                            id="current_password"
                            name="current_password"
                            type="password"
                            class="profile-input"
                            autocomplete="current-password"
                            required
                        >

                        @error('current_password', 'updatePassword')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="profile-label">
                            Password Baru
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="profile-input"
                            autocomplete="new-password"
                            required
                        >

                        @error('password', 'updatePassword')
                            <div class="profile-error">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="profile-label">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            class="profile-input"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-profile-primary">
                        <i class="bi bi-shield-lock"></i>
                        Update Password
                    </button>
                </form>
            </div>

            @if($isSeller)
                <div class="profile-card">
                    <div class="profile-card-header">
                        <div class="profile-card-icon">
                            <i class="bi bi-shop"></i>
                        </div>

                        <div>
                            <h2 class="profile-card-title">
                                Seller Information
                            </h2>

                            <p class="profile-card-description">
                                Informasi mengenai akun seller marketplace.
                            </p>
                        </div>
                    </div>

                    <div class="seller-notice">
                        <div class="seller-notice-icon">
                            <i class="bi bi-info-circle"></i>
                        </div>

                        <div>
                            <div class="seller-notice-title">
                                Akun seller terhubung dengan produk dan pesanan
                            </div>

                            <p class="seller-notice-text">
                                Penghapusan akun seller tidak tersedia dari halaman profile
                                karena akun dapat memiliki data produk dan transaksi aktif.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="profile-card danger-zone">
                    <div class="profile-card-header">
                        <div class="profile-card-icon">
                            <i class="bi bi-trash"></i>
                        </div>

                        <div>
                            <h2 class="profile-card-title">
                                Delete Account
                            </h2>

                            <p class="profile-card-description">
                                Hapus akun buyer secara permanen.
                            </p>
                        </div>
                    </div>

                    <div class="danger-note">
                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Setelah akun dihapus, seluruh data akun tidak dapat dikembalikan.
                        Masukkan password untuk mengonfirmasi penghapusan.
                    </div>

                    <form
                        method="POST"
                        action="{{ route('profile.destroy') }}"
                        onsubmit="return confirm('Yakin ingin menghapus akun secara permanen?')"
                    >
                        @csrf
                        @method('DELETE')

                        <div class="mb-4">
                            <label for="delete_password" class="profile-label">
                                Konfirmasi Password
                            </label>

                            <input
                                id="delete_password"
                                name="password"
                                type="password"
                                class="profile-input"
                                placeholder="Masukkan password akun"
                                required
                            >

                            @error('password', 'userDeletion')
                                <div class="profile-error">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-profile-danger">
                            <i class="bi bi-trash"></i>
                            Delete My Account
                        </button>
                    </form>
                </div>
            @endif

        </div>

    </div>

</div>

@endsection
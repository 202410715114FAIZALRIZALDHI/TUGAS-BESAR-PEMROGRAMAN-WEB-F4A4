@extends('layouts.main')

@push('styles')
<style>
    .admin-page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 24px;
    }

    .admin-subtitle {
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 0;
    }

    .summary-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        height: 100%;
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--panel-soft);
        color: var(--coffee-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 16px;
    }

    .summary-label {
        color: var(--muted);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .summary-value {
        font-size: 25px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 0;
    }

    .admin-table-card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 12px 28px rgba(53, 23, 20, 0.05);
        overflow: hidden;
    }

    .table-toolbar {
        padding: 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .table-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 2px;
    }

    .table-description {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 0;
    }

    .table-search {
        position: relative;
        width: 310px;
        max-width: 100%;
    }

    .table-search i {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: var(--muted);
    }

    .table-search input {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 10px 14px 10px 38px;
        background: #fffaf4;
        outline: none;
        font-size: 14px;
    }

    .table-search input:focus {
        border-color: var(--coffee-soft);
        box-shadow: 0 0 0 4px rgba(184, 107, 74, 0.12);
    }

    .admin-table {
        margin-bottom: 0;
    }

    .admin-table thead th {
        background: #f5eee8;
        color: var(--coffee-dark);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 15px 18px;
        border-bottom: 1px solid var(--border);
    }

    .admin-table tbody td {
        padding: 16px 18px;
        vertical-align: middle;
        border-color: var(--border);
        font-size: 14px;
    }

    .user-identity {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: var(--coffee-light);
        color: var(--coffee-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        flex-shrink: 0;
    }

    .user-name {
        font-weight: 800;
        color: var(--coffee-dark);
        margin-bottom: 1px;
    }

    .user-email {
        color: var(--muted);
        font-size: 12px;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .role-admin {
        background: #ead6c8;
        color: #6f352a;
    }

    .role-seller {
        background: #dbeafe;
        color: #1e40af;
    }

    .role-buyer {
        background: #dff2e3;
        color: #2f7a42;
    }

    .role-form {
        display: flex;
        gap: 8px;
        align-items: center;
        min-width: 255px;
    }

    .role-form .form-select {
        min-width: 130px;
    }

    .btn-update-role {
        background: var(--coffee-dark);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .btn-update-role:hover {
        background: #4a211d;
        color: white;
    }

    .btn-delete-user {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 10px;
        background: #fee2e2;
        color: #991b1b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-delete-user:hover {
        background: #fecaca;
        color: #7f1d1d;
    }

    .current-account {
        display: inline-flex;
        background: #f3e6dc;
        color: var(--coffee-brown);
        border-radius: 999px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .table-search {
            width: 100%;
        }

        .role-form {
            min-width: 230px;
        }
    }
</style>
@endpush

@section('content')

@php
    $totalAdmin = $users->where('role', 'admin')->count();
    $totalSeller = $users->where('role', 'seller')->count();
    $totalBuyer = $users->where('role', 'buyer')->count();
@endphp

<div class="admin-page-header">
    <div>
        <div class="page-kicker">User Management</div>

        <h1 class="page-title mb-2">
            Manage Users
        </h1>

        <p class="admin-subtitle">
            Kelola akun dan hak akses pengguna Kopi Kita Roastery.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-4 mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger border-0 rounded-4 mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-people"></i>
            </div>

            <div class="summary-label">Total Users</div>
            <p class="summary-value">{{ $users->count() }}</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div class="summary-label">Admin</div>
            <p class="summary-value">{{ $totalAdmin }}</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-shop"></i>
            </div>

            <div class="summary-label">Seller</div>
            <p class="summary-value">{{ $totalSeller }}</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-bag"></i>
            </div>

            <div class="summary-label">Buyer</div>
            <p class="summary-value">{{ $totalBuyer }}</p>
        </div>
    </div>
</div>

<div class="admin-table-card">
    <div class="table-toolbar">
        <div>
            <div class="table-title">User List</div>
            <p class="table-description">
                Daftar seluruh pengguna yang terdaftar.
            </p>
        </div>

        <div class="table-search">
            <i class="bi bi-search"></i>

            <input
                type="text"
                id="userSearch"
                placeholder="Search name, email, or role..."
            >
        </div>
    </div>

    <div class="table-responsive">
        <table class="table admin-table align-middle" id="userTable">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Change Role</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="user-identity">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="user-name">
                                        {{ $user->name }}
                                    </div>

                                    <div class="user-email">
                                        {{ $user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="role-badge role-{{ $user->role }}">
                                {{ $user->role }}
                            </span>
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $user->created_at->format('d M Y') }}
                            </div>

                            <div class="text-muted small">
                                {{ $user->created_at->format('H:i') }}
                            </div>
                        </td>

                        <td>
                            <form
                                action="/admin/users/{{ $user->id }}/role"
                                method="POST"
                                class="role-form"
                            >
                                @csrf
                                @method('PUT')

                                <select name="role" class="form-select">
                                    <option value="buyer" {{ $user->role == 'buyer' ? 'selected' : '' }}>
                                        Buyer
                                    </option>

                                    <option value="seller" {{ $user->role == 'seller' ? 'selected' : '' }}>
                                        Seller
                                    </option>

                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>
                                </select>

                                <button type="submit" class="btn-update-role">
                                    Update
                                </button>
                            </form>
                        </td>

                        <td class="text-center">
                            @if($user->id == Auth::id())
                                <span class="current-account">
                                    Current Account
                                </span>
                            @else
                                <form
                                    action="/admin/users/{{ $user->id }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete-user"
                                        onclick="return confirm('Yakin mau menghapus user ini?')"
                                        title="Delete User"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            Belum ada user terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const userSearch = document.getElementById('userSearch');
    const userRows = document.querySelectorAll('#userTable tbody tr');

    userSearch.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        userRows.forEach(function (row) {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush
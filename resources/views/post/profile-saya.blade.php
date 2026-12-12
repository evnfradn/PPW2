@extends('layouts.app')

@section('title', 'Profile Saya')

@section('content')
<div class="detail-wrap">
    <div class="card">
        <div class="profile-head">
            @if (Auth::user()->photo_square ?? Auth::user()->photo)
                <img src="{{ asset('storage/' . (Auth::user()->photo_square ?? Auth::user()->photo)) }}" alt="{{ Auth::user()->name }}" class="profile-avatar" width="64" height="64">
            @else
                <div class="profile-avatar is-initial" aria-hidden="true">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            @endif
            <div class="profile-head-main">
                <h1 class="page-title" style="font-size: 1.5rem;">{{ Auth::user()->name }}</h1>
                <p class="page-lead" style="font-size: 0.9rem;">{{ Auth::user()->email }}</p>
            </div>
            <span class="badge-status">Role: {{ strtoupper(Auth::user()->role ?? 'user') }}</span>
        </div>

        <dl class="ledger" style="margin-bottom: 1.5rem;">
            <div class="ledger-row">
                <dt class="ledger-label">ID Pengguna</dt>
                <dd class="ledger-value tabular-nums">#{{ Auth::user()->id }}</dd>
            </div>
            <div class="ledger-row">
                <dt class="ledger-label">Status Akun</dt>
                <dd class="ledger-value">Aktif (Terotentikasi)</dd>
            </div>
            <div class="ledger-row">
                <dt class="ledger-label">Waktu Bergabung</dt>
                <dd class="ledger-value tabular-nums">{{ Auth::user()->created_at ? Auth::user()->created_at->format('d F Y, H:i') : '-' }}</dd>
            </div>
            <div class="ledger-row">
                <dt class="ledger-label">Hak Akses Manajemen Project</dt>
                <dd class="ledger-value {{ Auth::user()->role === 'admin' ? '' : 'is-danger' }}">
                    {{ Auth::user()->role === 'admin' ? 'Diizinkan (Admin)' : 'Dibatasi (403 Forbidden)' }}
                </dd>
            </div>
        </dl>

        <div class="page-actions" style="justify-content: flex-end;">
            <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-secondary">Edit Profil &amp; Foto</a>
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('projects.index') }}" class="btn btn-primary">Kelola Projects</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="delete-form">
                @csrf
                <button type="submit" class="btn btn-danger">Keluar (Logout)</button>
            </form>
        </div>
    </div>
</div>
@endsection

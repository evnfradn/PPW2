@extends('layouts.app')

@section('title', 'Detail Pesan Kontak')

@section('content')
<div class="form-container">
    <div class="page-head">
        <div>
            <span class="kicker-label tabular-nums">Pesan masuk #{{ $contact->id }}</span>
            <h1 class="page-title">{{ $contact->subject ?: '(Tanpa Subjek)' }}</h1>
        </div>
        <a href="{{ route('post.contacts.index') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar Pesan</a>
    </div>

    <div class="card" style="margin-bottom: 1.5rem;">
        <!-- Metadata pengirim -->
        <dl class="ledger" style="margin-bottom: 1.5rem;">
            <div class="ledger-row">
                <dt class="ledger-label">Nama Pengirim</dt>
                <dd class="ledger-value">{{ $contact->name }}</dd>
            </div>
            <div class="ledger-row">
                <dt class="ledger-label">Alamat Email</dt>
                <dd class="ledger-value">
                    <a href="mailto:{{ $contact->email }}" class="link-quiet" style="color: var(--text-primary);">{{ $contact->email }}</a>
                </dd>
            </div>
            <div class="ledger-row">
                <dt class="ledger-label">Waktu Diterima</dt>
                <dd class="ledger-value tabular-nums">{{ $contact->created_at->format('d F Y, H:i:s') }}</dd>
            </div>
            <div class="ledger-row">
                <dt class="ledger-label">Status Baca</dt>
                <dd class="ledger-value"><span class="badge-status">Sudah Dibaca</span></dd>
            </div>
        </dl>

        <!-- Isi pesan -->
        <div>
            <span class="form-label">Isi Pesan:</span>
            <div class="message-body">
{{ $contact->message }}
            </div>
        </div>

        <!-- Aksi -->
        <div class="form-actions" style="justify-content: space-between; align-items: center;">
            <a href="mailto:{{ $contact->email }}?subject=Balasan: {{ urlencode($contact->subject) }}" class="btn btn-primary">Balas via Email</a>

            <form action="{{ route('post.contacts.destroy', $contact->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Hapus pesan kontak ini secara permanen?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection

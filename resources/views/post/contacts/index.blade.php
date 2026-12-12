@extends('layouts.app')

@section('title', 'Manajemen Pesan Kontak (Admin)')

@section('content')
<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Pesan Kontak Masuk</h1>
            <p class="page-lead">Kelola seluruh pesan dan masukan yang dikirim melalui formulir kontak publik.</p>
        </div>
        <a href="{{ route('post.dashboard.index') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Pengirim</th>
                    <th>Subjek</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $c)
                    <tr class="{{ $c->is_read ? '' : 'is-unread' }}">
                        <td>
                            <strong style="color: var(--text-primary); display: block; font-size: 0.95rem;">{{ $c->name }}</strong>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $c->email }}</span>
                        </td>
                        <td style="max-width: 280px;">
                            <strong>{{ $c->subject ?: '(Tanpa Subjek)' }}</strong>
                            <div style="font-size: 0.8rem; color: var(--text-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ Str::limit($c->message, 50) }}
                            </div>
                        </td>
                        <td class="tabular-nums" style="font-size: 0.8rem; color: var(--text-muted); white-space: nowrap;">
                            {{ $c->created_at->format('d M Y, H:i') }}
                        </td>
                        <td>
                            @if ($c->is_read)
                                <span class="badge-status">Sudah Dibaca</span>
                            @else
                                <span class="badge-solid">Belum Dibaca</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div class="list-row-actions" style="justify-content: flex-end;">
                                <a href="{{ route('post.contacts.show', $c->id) }}" class="btn btn-secondary btn-sm" aria-label="Buka pesan dari {{ $c->name }}">Buka</a>
                                <form action="{{ route('post.contacts.destroy', $c->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus pesan dari {{ $c->name }}">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 2.5rem; text-align: center; color: var(--text-muted);">
                            Belum ada pesan kontak yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $contacts->links() }}
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
@php($isAdmin = auth()->user()?->isAdmin() ?? false)
<div>
    <div class="section-header">
        <h1 class="section-title">Gallery</h1>
        <p class="section-subtitle">
            Kumpulan foto beserta judul dan deskripsinya. Klik sebuah foto untuk memperbesarnya.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <p class="result-bar">
        <span class="result-count">Total foto: <span class="tabular-nums">{{ $galleries->total() }}</span></span>
        @if($isAdmin)
            <a href="{{ route('gallery.create') }}" class="btn btn-primary btn-sm">Tambah Foto</a>
        @endif
    </p>

    <div class="gallery-grid">
        @forelse ($galleries as $gallery)
            <div class="gallery-item">
                <button
                    type="button"
                    class="gallery-trigger gallery-lightbox-trigger"
                    data-src="{{ $gallery->picture_url }}"
                    data-caption="{{ $gallery->title }}"
                    aria-label="Perbesar foto {{ $gallery->title }}"
                >
                    <img src="{{ $gallery->picture_url }}" alt="{{ $gallery->title }}" width="480" height="320" loading="lazy">
                </button>
                <div class="gallery-item-body">
                    <span class="gallery-caption">{{ $gallery->title }}</span>
                    <p class="gallery-desc">{{ \Illuminate\Support\Str::limit($gallery->description, 110) }}</p>
                    <span class="gallery-meta tabular-nums">{{ $gallery->created_at->format('d/m/Y') }}</span>

                    @if($isAdmin)
                        <div class="gallery-admin">
                            <a href="{{ route('gallery.edit', $gallery) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="{{ route('gallery.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus foto &quot;{{ $gallery->title }}&quot; secara permanen? Tindakan ini tidak bisa dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <h3>Belum ada foto di gallery.</h3>
                @if($isAdmin)
                    <p>Unggah foto pertama untuk mengisi halaman ini.</p>
                    <a href="{{ route('gallery.create') }}" class="btn btn-primary">Tambah Foto</a>
                @else
                    <p>Foto akan tampil di sini setelah admin mengunggahnya.</p>
                @endif
            </div>
        @endforelse
    </div>

    <div class="pagination-wrap">
        {{ $galleries->links() }}
    </div>
</div>

@include('partials.lightbox')
@endsection

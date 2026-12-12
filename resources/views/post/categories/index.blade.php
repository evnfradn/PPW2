@extends('layouts.app')

@section('title', 'Kelola Kategori (Admin)')

@section('content')
<div class="form-container">
    <div class="page-head">
        <div>
            <h1 class="page-title">Manajemen Kategori</h1>
            <p class="page-lead">Setiap perubahan otomatis menghapus cache <code>portfolio.categories</code> dan <code>portfolio.featured</code>.</p>
        </div>
        <a href="{{ route('post.dashboard.index') }}" class="btn btn-secondary btn-sm">Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <!-- Form tambah kategori -->
    <section class="card" style="margin-bottom: 1.5rem;" aria-labelledby="add-title">
        <h2 class="card-title" id="add-title" style="font-size: 1.05rem;">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('post.categories.store') }}" class="inline-add">
            @csrf
            <div>
                <label for="new-category" class="form-label">Nama kategori</label>
                <input type="text" id="new-category" name="name" class="form-field" value="{{ old('name') }}" placeholder="Nama kategori..." required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah Kategori</button>
        </form>
    </section>

    <!-- Daftar kategori -->
    <section class="card" aria-labelledby="list-title">
        <h2 class="card-title" id="list-title" style="font-size: 1.05rem; margin-bottom: 0.5rem;">Daftar Kategori ({{ $categories->count() }})</h2>
        @forelse($categories as $category)
            <div class="edit-row">
                <form method="POST" action="{{ route('post.categories.update', $category) }}" class="edit-row-form">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" class="form-field" value="{{ $category->name }}" aria-label="Nama kategori" required>
                    <span class="tech-badge tabular-nums" style="white-space: nowrap;">{{ $category->projects_count }} project</span>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </form>
                <form method="POST" action="{{ route('post.categories.destroy', $category) }}" class="delete-form" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus kategori {{ $category->name }}">Hapus</button>
                </form>
            </div>
        @empty
            <p class="empty-note">Belum ada kategori.</p>
        @endforelse
    </section>
</div>
@endsection

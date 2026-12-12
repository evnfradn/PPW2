@extends('layouts.app')

@section('title', 'Kelola Experiences (Admin)')

@section('content')
<div class="form-container">
    <div class="page-head">
        <div>
            <h1 class="page-title">Manajemen Experiences</h1>
            <p class="page-lead">Setiap perubahan otomatis menghapus cache <code>portfolio.experiences</code>.</p>
        </div>
        <a href="{{ route('post.dashboard.index') }}" class="btn btn-secondary btn-sm">Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="card" style="margin-bottom: 1.5rem;" aria-labelledby="add-title">
        <h2 class="card-title" id="add-title" style="font-size: 1.05rem;">Tambah Experience Baru</h2>
        <form method="POST" action="{{ route('post.experiences.store') }}" class="stack-form">
            @csrf
            <div class="field-row">
                <div>
                    <label for="new-position" class="form-label">Posisi / Peran</label>
                    <input type="text" id="new-position" name="position" class="form-field" value="{{ old('position') }}" placeholder="Posisi / Peran" required>
                </div>
                <div>
                    <label for="new-company" class="form-label">Perusahaan / Organisasi</label>
                    <input type="text" id="new-company" name="company" class="form-field" value="{{ old('company') }}" placeholder="Perusahaan / Organisasi" required>
                </div>
                <div>
                    <label for="new-period" class="form-label">Periode</label>
                    <input type="text" id="new-period" name="period" class="form-field" value="{{ old('period') }}" placeholder="misal: 2025 - Sekarang" required>
                </div>
            </div>
            <div>
                <label for="new-description" class="form-label">Deskripsi singkat peran</label>
                <textarea id="new-description" name="description" rows="2" class="form-field" placeholder="Deskripsi singkat peran...">{{ old('description') }}</textarea>
            </div>
            <div class="edit-block-actions">
                <button type="submit" class="btn btn-primary">Tambah Experience</button>
            </div>
        </form>
    </section>

    <section class="card" aria-labelledby="list-title">
        <h2 class="card-title" id="list-title" style="font-size: 1.05rem; margin-bottom: 0.5rem;">Daftar Experiences ({{ $experiences->count() }})</h2>
        @forelse($experiences as $exp)
            <div class="edit-block">
                <form id="exp-update-{{ $exp->id }}" method="POST" action="{{ route('post.experiences.update', $exp) }}" class="stack-form" style="gap: 0.6rem;">
                    @csrf
                    @method('PUT')
                    <div class="field-row">
                        <input type="text" name="position" class="form-field" value="{{ $exp->position }}" aria-label="Posisi" required>
                        <input type="text" name="company" class="form-field" value="{{ $exp->company }}" aria-label="Perusahaan" required>
                        <input type="text" name="period" class="form-field" value="{{ $exp->period }}" aria-label="Periode" required>
                    </div>
                    <textarea name="description" rows="2" class="form-field" aria-label="Deskripsi">{{ $exp->description }}</textarea>
                </form>
                <div class="edit-block-actions">
                    <button type="submit" form="exp-update-{{ $exp->id }}" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                    <form method="POST" action="{{ route('post.experiences.destroy', $exp) }}" class="delete-form" onsubmit="return confirm('Hapus experience ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus experience {{ $exp->position }}">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="empty-note">Belum ada data experience.</p>
        @endforelse
    </section>
</div>
@endsection

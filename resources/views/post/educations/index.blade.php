@extends('layouts.app')

@section('title', 'Kelola Educations (Admin)')

@section('content')
<div class="form-container">
    <div class="page-head">
        <div>
            <h1 class="page-title">Manajemen Educations</h1>
            <p class="page-lead">Setiap perubahan otomatis menghapus cache <code>portfolio.educations</code>.</p>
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
        <h2 class="card-title" id="add-title" style="font-size: 1.05rem;">Tambah Riwayat Pendidikan</h2>
        <form method="POST" action="{{ route('post.educations.store') }}" class="stack-form">
            @csrf
            <div class="field-row">
                <div>
                    <label for="new-degree" class="form-label">Jenjang / Jurusan</label>
                    <input type="text" id="new-degree" name="degree" class="form-field" value="{{ old('degree') }}" placeholder="Jenjang / Jurusan" required>
                </div>
                <div>
                    <label for="new-institution" class="form-label">Institusi / Universitas</label>
                    <input type="text" id="new-institution" name="institution" class="form-field" value="{{ old('institution') }}" placeholder="Institusi / Universitas" required>
                </div>
                <div>
                    <label for="new-period" class="form-label">Periode</label>
                    <input type="text" id="new-period" name="period" class="form-field" value="{{ old('period') }}" placeholder="misal: 2025 - Sekarang" required>
                </div>
            </div>
            <div>
                <label for="new-badges" class="form-label">Topik / Badges (pisahkan koma)</label>
                <input type="text" id="new-badges" name="badges" class="form-field" value="{{ old('badges') }}" placeholder="Topik / Badges (pisahkan koma)">
            </div>
            <div>
                <label for="new-description" class="form-label">Deskripsi singkat pendidikan</label>
                <textarea id="new-description" name="description" rows="2" class="form-field" placeholder="Deskripsi singkat pendidikan...">{{ old('description') }}</textarea>
            </div>
            <div class="edit-block-actions">
                <button type="submit" class="btn btn-primary">Tambah Education</button>
            </div>
        </form>
    </section>

    <section class="card" aria-labelledby="list-title">
        <h2 class="card-title" id="list-title" style="font-size: 1.05rem; margin-bottom: 0.5rem;">Daftar Educations ({{ $educations->count() }})</h2>
        @forelse($educations as $edu)
            <div class="edit-block">
                <form id="edu-update-{{ $edu->id }}" method="POST" action="{{ route('post.educations.update', $edu) }}" class="stack-form" style="gap: 0.6rem;">
                    @csrf
                    @method('PUT')
                    <div class="field-row">
                        <input type="text" name="degree" class="form-field" value="{{ $edu->degree }}" aria-label="Jenjang atau jurusan" required>
                        <input type="text" name="institution" class="form-field" value="{{ $edu->institution }}" aria-label="Institusi" required>
                        <input type="text" name="period" class="form-field" value="{{ $edu->period }}" aria-label="Periode" required>
                    </div>
                    <input type="text" name="badges" class="form-field" value="{{ $edu->badges }}" placeholder="Topik / Badges" aria-label="Topik atau badges">
                    <textarea name="description" rows="2" class="form-field" aria-label="Deskripsi">{{ $edu->description }}</textarea>
                </form>
                <div class="edit-block-actions">
                    <button type="submit" form="edu-update-{{ $edu->id }}" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                    <form method="POST" action="{{ route('post.educations.destroy', $edu) }}" class="delete-form" onsubmit="return confirm('Hapus data pendidikan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus pendidikan {{ $edu->degree }}">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="empty-note">Belum ada data pendidikan.</p>
        @endforelse
    </section>
</div>
@endsection

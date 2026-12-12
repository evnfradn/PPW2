@extends('layouts.app')

@section('title', 'Kelola Skills (Admin)')

@section('content')
<div class="form-container">
    <div class="page-head">
        <div>
            <h1 class="page-title">Manajemen Skills</h1>
            <p class="page-lead">Setiap perubahan otomatis menghapus cache <code>portfolio.skills</code>.</p>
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
        <h2 class="card-title" id="add-title" style="font-size: 1.05rem;">Tambah Skill Baru</h2>
        <form method="POST" action="{{ route('post.skills.store') }}" class="inline-add">
            @csrf
            <div>
                <label for="new-skill" class="form-label">Nama skill</label>
                <input type="text" id="new-skill" name="name" class="form-field" value="{{ old('name') }}" placeholder="Nama skill (misal: Redis Cache)" required>
            </div>
            <div class="is-narrow">
                <label for="new-level" class="form-label">Level (%)</label>
                <input type="number" id="new-level" name="level" class="form-field" value="{{ old('level', 85) }}" min="1" max="100" required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah Skill</button>
        </form>
    </section>

    <section class="card" aria-labelledby="list-title">
        <h2 class="card-title" id="list-title" style="font-size: 1.05rem; margin-bottom: 0.5rem;">Daftar Skills ({{ $skills->count() }})</h2>
        @forelse($skills as $skill)
            <div class="edit-row">
                <form method="POST" action="{{ route('post.skills.update', $skill) }}" class="edit-row-form">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" class="form-field" value="{{ $skill->name }}" aria-label="Nama skill" required>
                    <input type="number" name="level" class="form-field is-narrow" value="{{ $skill->level }}" min="1" max="100" aria-label="Level skill dalam persen" required>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </form>
                <form method="POST" action="{{ route('post.skills.destroy', $skill) }}" class="delete-form" onsubmit="return confirm('Hapus skill {{ $skill->name }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus skill {{ $skill->name }}">Hapus</button>
                </form>
            </div>
        @empty
            <p class="empty-note">Belum ada data skill.</p>
        @endforelse
    </section>
</div>
@endsection

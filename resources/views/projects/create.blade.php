@extends('layouts.app')

@section('title', 'Tambah Project Baru')

@section('content')
<div class="form-container">
    <div class="page-head">
        <h1 class="page-title">Tambah Project Baru</h1>
        <a href="{{ route('projects.admin.index') }}" class="btn btn-secondary btn-sm">Batal &amp; Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" class="stack-form">
            @csrf

            <!-- Nama / Judul Project -->
            <div>
                <label for="name" class="form-label">
                    Nama Project <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input type="text" id="name" name="name" class="form-field" value="{{ old('name', old('title')) }}" placeholder="Masukkan nama project...">
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category_id" class="form-label">
                    Kategori <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <select id="category_id" name="category_id" class="form-field">
                    <option value="">Pilih Kategori Project</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Relasi multi-teknologi -->
            <fieldset>
                <legend class="form-label">Teknologi yang Digunakan (Relasi Many-to-Many)</legend>
                <div class="check-grid">
                    @foreach ($technologies as $tech)
                        <label class="check-row">
                            <input
                                type="checkbox"
                                class="check-input"
                                name="technologies[]"
                                value="{{ $tech->id }}"
                                {{ is_array(old('technologies')) && in_array($tech->id, old('technologies')) ? 'checked' : '' }}
                            >
                            <span>{{ $tech->name }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <!-- Short Description -->
            <div>
                <label for="short_description" class="form-label">Ringkasan Singkat (Short Description)</label>
                <input type="text" id="short_description" name="short_description" class="form-field" value="{{ old('short_description') }}" placeholder="Ringkasan singkat untuk tampilan kartu...">
            </div>

            <!-- Upload Thumbnail -->
            <div>
                <label for="thumbnail" class="form-label">File Thumbnail (Gambar, maks 2MB)</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="form-field">
                @error('thumbnail')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi Lengkap -->
            <div>
                <label for="description" class="form-label">
                    Deskripsi Lengkap <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <textarea id="description" name="description" rows="4" class="form-field" placeholder="Jelaskan mengenai project ini...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status dan tanggal proyek -->
            <div class="grid-2col">
                <div>
                    <label for="status" class="form-label">
                        Status Publikasi <span class="required-mark" aria-hidden="true">*</span>
                    </label>
                    <select id="status" name="status" class="form-field">
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published (Tampil di Publik)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Hanya Admin)</option>
                    </select>
                </div>

                <div>
                    <label for="project_date" class="form-label">Tanggal Pengerjaan Proyek</label>
                    <input type="date" id="project_date" name="project_date" class="form-field" value="{{ old('project_date', date('Y-m-d')) }}">
                </div>
            </div>

            <!-- Project unggulan -->
            <label class="check-row">
                <input type="checkbox" class="check-input" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                <span>Tandai sebagai Project Unggulan (tampil di halaman Home &amp; di-cache)</span>
            </label>

            <!-- URL demo dan repository -->
            <div class="grid-2col">
                <div>
                    <label for="project_url" class="form-label">URL Demo (Opsional)</label>
                    <input type="url" id="project_url" name="project_url" class="form-field" value="{{ old('project_url') }}" placeholder="https://...">
                </div>
                <div>
                    <label for="repository_url" class="form-label">Repository URL (Opsional)</label>
                    <input type="url" id="repository_url" name="repository_url" class="form-field" value="{{ old('repository_url', old('github_url')) }}" placeholder="https://github.com/...">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('projects.admin.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Project</button>
            </div>
        </form>
    </div>
</div>
@endsection

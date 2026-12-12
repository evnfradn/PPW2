@extends('layouts.app')

@section('title', 'Edit Project: ' . ($project->name ?? $project->title))

@section('content')
<div class="form-container">
    <div class="page-head">
        <h1 class="page-title">Edit Data Project</h1>
        <a href="{{ route('projects.admin.show', $project->id) }}" class="btn btn-secondary btn-sm">Batal &amp; Kembali</a>
    </div>

    <div class="card" style="margin-bottom: 2rem;">
        <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="stack-form">
            @csrf
            @method('PUT')

            <!-- Nama Project -->
            <div>
                <label for="name" class="form-label">
                    Nama Project <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input type="text" id="name" name="name" class="form-field" value="{{ old('name', $project->name ?? $project->title) }}">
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
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $project->category_id) == $cat->id ? 'selected' : '' }}>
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
                    @php
                        $selectedTechIds = old('technologies', $project->technologies->pluck('id')->toArray());
                    @endphp
                    @foreach ($technologies as $tech)
                        <label class="check-row">
                            <input
                                type="checkbox"
                                class="check-input"
                                name="technologies[]"
                                value="{{ $tech->id }}"
                                {{ in_array($tech->id, $selectedTechIds) ? 'checked' : '' }}
                            >
                            <span>{{ $tech->name }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <!-- Short Description -->
            <div>
                <label for="short_description" class="form-label">Ringkasan Singkat (Short Description)</label>
                <input type="text" id="short_description" name="short_description" class="form-field" value="{{ old('short_description', $project->short_description) }}">
            </div>

            <!-- Thumbnail lama dan ganti baru -->
            <div>
                <span class="form-label">Thumbnail Saat Ini</span>
                @if($project->thumbnail)
                    <div class="current-thumb">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name ?? $project->title }}" width="120" height="72">
                        <span class="form-hint">Akan otomatis dihapus dari storage jika mengunggah berkas baru.</span>
                    </div>
                @else
                    <p class="form-hint" style="margin-bottom: 0.85rem;">Belum ada thumbnail.</p>
                @endif

                <label for="thumbnail" class="form-label">Pilih Thumbnail Baru (Opsional, maks 2MB)</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="form-field">
                @error('thumbnail')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="form-label">
                    Deskripsi Project <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <textarea id="description" name="description" rows="4" class="form-field">{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status dan tanggal proyek -->
            <div class="grid-2col">
                <div>
                    <label for="status" class="form-label">Status Publikasi</label>
                    <select id="status" name="status" class="form-field">
                        <option value="published" {{ old('status', $project->status) === 'published' || old('status', $project->status) === 'Selesai' ? 'selected' : '' }}>Published (Tampil di Publik)</option>
                        <option value="draft" {{ old('status', $project->status) === 'draft' || old('status', $project->status) === 'Dalam Pengembangan' ? 'selected' : '' }}>Draft (Hanya Admin)</option>
                    </select>
                </div>

                <div>
                    <label for="project_date" class="form-label">Tanggal Proyek</label>
                    <input type="date" id="project_date" name="project_date" class="form-field" value="{{ old('project_date', $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') : '') }}">
                </div>
            </div>

            <!-- Project unggulan -->
            <label class="check-row">
                <input type="checkbox" class="check-input" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
                <span>Tandai sebagai Project Unggulan (tampil di halaman Home &amp; di-cache)</span>
            </label>

            <!-- URL demo dan repository -->
            <div class="grid-2col">
                <div>
                    <label for="project_url" class="form-label">Demo URL (Opsional)</label>
                    <input type="url" id="project_url" name="project_url" class="form-field" value="{{ old('project_url', $project->project_url) }}" placeholder="https://...">
                </div>
                <div>
                    <label for="repository_url" class="form-label">Repository URL (Opsional)</label>
                    <input type="url" id="repository_url" name="repository_url" class="form-field" value="{{ old('repository_url', $project->repository_url ?? $project->github_url) }}" placeholder="https://github.com/...">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('projects.admin.show', $project->id) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

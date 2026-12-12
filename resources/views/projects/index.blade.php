@extends('layouts.app')

@section('title', 'Manajemen Project (Admin)')

@section('content')
<div>
    <div class="section-header">
        <h1 class="section-title">Manajemen Data Project</h1>
        <p class="section-subtitle">
            Kelola data portofolio, unggah galeri gambar, sesuaikan relasi kategori dan teknologi, serta atur status publikasi.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter bar admin -->
    <div class="card filter-panel">
        <form method="GET" action="{{ route('projects.admin.index') }}" class="inline-filter">
            <div class="inline-filter-grow">
                <label for="admin_search" class="form-label">Pencarian Admin</label>
                <input
                    type="text"
                    id="admin_search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul atau isi deskripsi..."
                    class="form-field"
                >
            </div>

            <div class="inline-filter-fixed">
                <label for="admin_status" class="form-label">Status</label>
                <select id="admin_status" name="status" class="form-field">
                    <option value="">Semua Status</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('projects.admin.index') }}" class="btn btn-secondary">Reset</a>
                <a href="{{ route('projects.trash') }}" class="btn btn-secondary">Trash ({{ $trashedCount ?? 0 }})</a>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Project</a>
            </div>
        </form>
    </div>

    <p class="result-bar">
        <span class="result-count">Total data: <span class="tabular-nums">{{ $projects->total() }}</span></span>
    </p>

    <!-- Daftar kartu proyek -->
    <div class="projects-grid">
        @forelse ($projects as $project)
            <article class="project-card">
                @if($project->thumbnail)
                    <div class="project-card-thumb">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name ?? $project->title }}" width="640" height="400" loading="lazy">
                    </div>
                @endif
                <div class="project-body">
                    <div class="project-card-header">
                        <div class="project-code-box" aria-hidden="true">
                            {{ $project->icon ? strtoupper($project->icon) : 'PROJ' }}
                        </div>
                        <div>
                            <span class="project-badge-category">{{ $project->category->name ?? $project->category ?? 'Umum' }}</span>
                            <h2 class="project-title">{{ $project->name ?? $project->title }}</h2>
                        </div>
                    </div>

                    <p class="project-desc">
                        {{ $project->short_description ?? Str::limit(strip_tags($project->description), 140) }}
                    </p>

                    <!-- Tech stack -->
                    <div class="badge-row" style="margin-bottom: 1rem;">
                        @forelse ($project->technologies as $tech)
                            <span class="tech-badge">{{ $tech->name }}</span>
                        @empty
                            @if($project->tech_stack)
                                @foreach(explode(',', $project->tech_stack) as $tech)
                                    <span class="tech-badge">{{ trim($tech) }}</span>
                                @endforeach
                            @endif
                        @endforelse
                    </div>

                    <div class="project-card-footer">
                        <span class="project-status-indicator {{ in_array($project->status, ['published', 'Selesai']) ? 'status-done' : 'status-progress' }}">
                            {{ ucfirst($project->status) }}
                        </span>

                        <div class="project-footer-links">
                            <a href="{{ route('projects.admin.show', $project->id) }}" class="btn btn-sm btn-secondary" aria-label="Lihat detail {{ $project->name ?? $project->title }}">Detail</a>
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-primary" aria-label="Edit {{ $project->name ?? $project->title }}">Edit</a>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus project &quot;{{ $project->name ?? $project->title }}&quot;?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" aria-label="Hapus {{ $project->name ?? $project->title }}">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>Belum Ada Data Project</h3>
                <p>Tidak ada proyek yang sesuai dengan kriteria filter saat ini.</p>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Project Pertama</a>
            </div>
        @endforelse
    </div>

    <!-- Paginasi admin -->
    <div class="pagination-wrap">
        {{ $projects->links() }}
    </div>
</div>
@endsection

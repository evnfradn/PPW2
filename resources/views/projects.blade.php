@extends('layouts.app')

@section('title', 'Katalog Project - Search, Filter & Sorting')

@section('content')
<div class="projects-catalog-container">
    <!-- Header Halaman -->
    <div class="section-header">
        <h1 class="section-title">Katalog Proyek</h1>
        <p class="section-subtitle">
            Telusuri portofolio karya dan proyek praktikum melalui fitur pencarian kata kunci, penyaringan multi-kategori, relasi teknologi, dan pengurutan dinamis.
        </p>
    </div>

    <!-- Form pencarian dan filter -->
    <div class="card filter-panel">
        <form method="GET" action="{{ route('projects') }}">
            <div class="filter-grid">
                <div>
                    <label for="search" class="form-label">Kata Kunci Pencarian</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul, ringkasan, atau deskripsi proyek..."
                        class="form-field"
                    >
                </div>

                <!-- Dropdown Filter Kategori -->
                <div>
                    <label for="category" class="form-label">Kategori</label>
                    <select id="category" name="category" class="form-field">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $c)
                            @if(filled($c->slug))
                                <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>
                                    {{ $c->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Filter Teknologi -->
                <div>
                    <label for="technology" class="form-label">Teknologi</label>
                    <select id="technology" name="technology" class="form-field">
                        <option value="">Semua Teknologi</option>
                        @foreach ($technologies as $t)
                            @if(filled($t->slug))
                                <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>
                                    {{ $t->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown pengurutan -->
                <div>
                    <label for="sort" class="form-label">Urutkan</label>
                    <select id="sort" name="sort" class="form-field">
                        <option value="latest" @selected(request('sort') === 'latest' || !request('sort'))>Terbaru</option>
                        <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                        <option value="az" @selected(request('sort') === 'az')>Abjad (A - Z)</option>
                        <option value="project_date" @selected(request('sort') === 'project_date')>Tanggal Proyek</option>
                    </select>
                </div>
            </div>

            <!-- Parameter aktif + tombol aksi -->
            <div class="filter-footer">
                <div class="filter-active">
                    <span>Parameter aktif:</span>
                    @if(request('search'))
                        <span class="badge-status">Cari: &quot;{{ request('search') }}&quot;</span>
                    @endif
                    @if(request('category'))
                        <span class="badge-status">Kategori: {{ request('category') }}</span>
                    @endif
                    @if(request('technology'))
                        <span class="badge-status">Teknologi: {{ request('technology') }}</span>
                    @endif
                    @if(request('sort'))
                        <span class="badge-status">Sort: {{ request('sort') }}</span>
                    @endif
                    @if(!request('search') && !request('category') && !request('technology') && (!request('sort') || request('sort') === 'latest'))
                        <span class="text-quiet">Standar (semua data)</span>
                    @endif
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                    <a href="{{ route('projects') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Jumlah hasil -->
    <div class="result-bar">
        <div>
            <span class="result-count">{{ $projects->total() }} hasil ditemukan</span>
            @if($projects->total() > 0)
                <span class="result-meta">
                    Halaman {{ $projects->currentPage() }} dari {{ $projects->lastPage() }}
                </span>
            @endif
        </div>

        @auth
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">Tambah Project</a>
        @endauth
    </div>

    <!-- Grid Kartu Proyek -->
    <div class="projects-grid">
        @forelse ($projects as $project)
            <article class="project-card">
                <!-- Thumbnail -->
                @if ($project->thumbnail)
                    <div class="project-card-thumb">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name ?? $project->title }}" width="640" height="400" loading="lazy">
                    </div>
                @else
                    <div class="project-card-thumb is-empty" aria-hidden="true">
                        {{ $project->category->name ?? 'Portfolio' }}
                    </div>
                @endif

                <div class="project-card-body">
                    <!-- Kategori dan tanggal -->
                    <div class="project-card-meta">
                        <span class="project-badge-category">{{ $project->category->name ?? $project->category ?? 'Umum' }}</span>
                        @if ($project->project_date)
                            <span>{{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}</span>
                        @endif
                    </div>

                    <!-- Judul dengan tautan slug -->
                    <h2 class="project-card-title">
                        <a href="{{ route('projects.show', $project) }}">{{ $project->name ?? $project->title }}</a>
                    </h2>

                    <p class="project-card-desc">
                        {{ $project->short_description ?? Str::limit(strip_tags($project->description), 120) }}
                    </p>

                    <!-- Relasi teknologi -->
                    <div class="badge-row" style="margin-top: 0;">
                        @forelse ($project->technologies as $tech)
                            <span class="tech-badge">{{ $tech->name }}</span>
                        @empty
                            @if ($project->tech_stack)
                                @foreach(explode(',', $project->tech_stack) as $t)
                                    <span class="tech-badge">{{ trim($t) }}</span>
                                @endforeach
                            @endif
                        @endforelse
                    </div>

                    <div class="project-card-footer">
                        <span class="project-status-indicator {{ strtolower($project->status) === 'selesai' ? 'status-done' : 'status-progress' }}">
                            Status: <strong>{{ ucfirst($project->status) }}</strong>
                        </span>
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm" aria-label="Lihat detail {{ $project->name ?? $project->title }}">Lihat Detail</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>Tidak ada project yang cocok.</h3>
                <p>Silakan sesuaikan kata kunci pencarian atau ubah pilihan filter kategori dan teknologi.</p>
                <a href="{{ route('projects') }}" class="btn btn-primary">Reset Semua Filter</a>
            </div>
        @endforelse
    </div>

    <!-- Paginasi -->
    <div class="pagination-wrap">
        {{ $projects->links() }}
    </div>
</div>
@endsection

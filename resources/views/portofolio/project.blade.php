@extends('layouts.app')

@section('title', 'Detail Project: ' . ($project->name ?? $project->title))

@section('content')
<div class="detail-wrap">
    <div class="detail-toolbar">
        <a href="{{ route('projects') }}" class="btn btn-secondary btn-sm">Kembali ke Katalog</a>
        @auth
            <div class="detail-action-group">
                <a href="{{ route('post.dashboard.index') }}" class="btn btn-secondary btn-sm">Dashboard</a>
                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-primary btn-sm">Edit Project</a>
            </div>
        @endauth
    </div>

    <!-- Card utama project -->
    <article class="card detail-card">
        @if ($project->thumbnail)
            <div class="detail-cover">
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name ?? $project->title }}" width="900" height="420">
            </div>
        @endif

        <div class="detail-head">
            <div>
                <span class="project-badge-category">{{ $project->category->name ?? $project->category ?? 'Umum' }}</span>
                <h1 class="detail-title" style="margin-top: 0.6rem;">{{ $project->name ?? $project->title }}</h1>
                @if ($project->project_date)
                    <div class="detail-date">
                        Tanggal: {{ \Carbon\Carbon::parse($project->project_date)->format('d F Y') }}
                    </div>
                @endif
            </div>
            <span class="badge-status">Status: {{ ucfirst($project->status) }}</span>
        </div>

        @if($project->short_description)
            <p class="detail-lead">{{ $project->short_description }}</p>
        @endif

        <div class="detail-body">
            {{ $project->description }}
        </div>

        <div class="detail-foot">
            <div>
                <span class="detail-foot-label">Teknologi</span>
                <div class="badge-row" style="margin-top: 0;">
                    @forelse($project->technologies as $tech)
                        <span class="tech-badge">{{ $tech->name }}</span>
                    @empty
                        @if($project->tech_stack)
                            @foreach(explode(',', $project->tech_stack) as $t)
                                <span class="tech-badge">{{ trim($t) }}</span>
                            @endforeach
                        @else
                            <span class="text-quiet">-</span>
                        @endif
                    @endforelse
                </div>
            </div>
            <div class="detail-action-group">
                @if($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Live Demo</a>
                @endif
                @if($project->repository_url ?? $project->github_url)
                    <a href="{{ $project->repository_url ?? $project->github_url }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Source Code Repository</a>
                @endif
            </div>
        </div>
    </article>

    <!-- Galeri gambar project -->
    <section class="card detail-card" aria-labelledby="gallery-title">
        <h2 class="card-title" id="gallery-title">Galeri Project ({{ $project->images->count() }}/10)</h2>

        @if($project->images->isEmpty())
            <p class="text-quiet">Belum ada gambar gallery yang diunggah untuk proyek ini.</p>
        @else
            <div class="gallery-grid">
                @foreach ($project->images as $idx => $img)
                    <div class="gallery-item">
                        <button
                            type="button"
                            class="gallery-trigger gallery-lightbox-trigger"
                            data-src="{{ asset('storage/' . $img->image) }}"
                            data-caption="{{ $img->caption ?: ($project->name ?? $project->title) }}"
                            data-index="{{ $idx }}"
                            aria-label="Perbesar gambar {{ $img->caption ?: ($project->name ?? $project->title) }}"
                        >
                            <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->title }}" width="480" height="320" loading="lazy">
                        </button>
                        <div class="gallery-item-body">
                            <span class="gallery-caption">{{ $img->caption ?: 'Tanpa caption' }}</span>

                            @auth
                                <div class="gallery-admin">
                                    <!-- Form edit caption -->
                                    <form action="{{ route('post.projects.gallery.update', [$project->id, $img->id]) }}" method="POST" style="flex: 1;">
                                        @csrf
                                        @method('PUT')
                                        <label for="caption-{{ $img->id }}" class="sr-only">Caption gambar</label>
                                        <input type="text" id="caption-{{ $img->id }}" name="caption" value="{{ $img->caption }}" placeholder="Ubah caption" class="form-field">
                                        <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                    </form>

                                    <!-- Form hapus gambar -->
                                    <form action="{{ route('post.projects.gallery.destroy', [$project->id, $img->id]) }}" method="POST" onsubmit="return confirm('Hapus gambar ini dari gallery?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Form unggah galeri -->
        @auth
            <div class="gallery-upload">
                <h3 class="stack-group-title">Upload Foto Galeri Tambahan (Multiple Upload)</h3>
                <form action="{{ route('post.projects.gallery.store', $project->id) }}" method="POST" enctype="multipart/form-data" class="stack-form">
                    @csrf
                    <div class="grid-2col">
                        <div>
                            <label for="gallery-images" class="form-label">Pilih Gambar (Multiple, min. lebar 800px)</label>
                            <input type="file" id="gallery-images" name="images[]" multiple accept="image/*" class="form-field">
                        </div>
                        <div>
                            <label for="gallery-caption" class="form-label">Caption Bersama (Opsional)</label>
                            <input type="text" id="gallery-caption" name="caption" placeholder="Contoh: Preview Antarmuka" class="form-field">
                        </div>
                    </div>
                    @error('images')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                    @error('images.*')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Upload ke Gallery</button>
                    </div>
                </form>
            </div>
        @endauth
    </section>
</div>

@include('partials.lightbox')
@endsection

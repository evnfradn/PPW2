@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero-wrapper">
    <div class="hero-text-col">
        <p class="hero-status">
            <span class="status-dot" aria-hidden="true"></span>
            <span>Mahasiswa Aktif &bull; Open for Collaboration</span>
        </p>

        <h1 class="hero-heading">
            Halo, Saya <span class="hero-name-accent">Evan Fausta Pradana</span>
        </h1>

        <p class="hero-desc">
            Selamat datang di website portofolio saya! Dibangun menggunakan <strong>Laravel 12</strong> dan <strong>Blade Templating</strong> untuk memenuhi tugas praktikum Pemrograman Web Lanjut (Pertemuan 4). Fokus pada clean code, responsive design, dan arsitektur web modern.
        </p>

        <div class="hero-actions">
            <a href="{{ route('projects.index') }}" class="btn btn-primary">Lihat Proyek Saya</a>
            <a href="{{ route('about') }}" class="btn btn-secondary">Tentang Saya</a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-card-preview">
            <div class="hero-avatar-box" aria-hidden="true">EF</div>
            <h2 class="hero-profile-name">Evan Fausta Pradana</h2>
            <p class="hero-profile-role">Psikolog (AAMIIN)</p>
            <p class="hero-profile-desc">
                Mempelajari Laravel Framework, arsitektur MVC, Blade templating engine, routing, dan integrasi frontend modern.
            </p>

            <div class="badge-row">
                <span class="tech-badge">PHP 8.2</span>
                <span class="tech-badge">Laravel 12</span>
                <span class="tech-badge">Vite</span>
                <span class="tech-badge">Blade Views</span>
                <span class="tech-badge">MySQL</span>
            </div>
        </div>
    </div>
</section>

<!-- Project unggulan -->
<section class="page-section" aria-labelledby="featured-title">
    <div class="page-section-head">
        <h2 class="page-section-title" id="featured-title">Karya Pilihan</h2>
        <a href="{{ route('projects') }}" class="btn btn-secondary btn-sm">Semua Project</a>
    </div>

    @if($featured->isEmpty())
        <p class="empty-note">Belum ada project unggulan yang dipublikasikan.</p>
    @else
        <div class="ledger">
            @foreach($featured as $project)
                <article class="ledger-row project-row">
                    <div>
                        <span class="project-badge-category">{{ $project->category->name ?? $project->category ?? 'Umum' }}</span>
                    </div>
                    <div>
                        <h3>
                            <a href="{{ route('projects.show', $project) }}">{{ $project->name ?? $project->title }}</a>
                        </h3>
                        <p class="project-row-desc">
                            {{ $project->short_description ?? \Illuminate\Support\Str::limit(strip_tags($project->description), 110) }}
                        </p>
                    </div>
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm" aria-label="Lihat detail {{ $project->name ?? $project->title }}">Lihat Detail</a>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- Keahlian utama -->
<section class="page-section" aria-labelledby="skills-title">
    <h2 class="page-section-title" id="skills-title">Skills &amp; Kemampuan</h2>

    @if($skills->isEmpty())
        <p class="empty-note">Belum ada data skill.</p>
    @else
        <ul class="skill-list">
            @foreach($skills as $skill)
                <li class="skill-item">
                    <div class="skill-item-head">
                        <span>{{ $skill->name }}</span>
                        <span class="skill-level">{{ $skill->level }}%</span>
                    </div>
                    <div class="meter" aria-hidden="true"><span style="width: {{ (int) $skill->level }}%;"></span></div>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@endsection

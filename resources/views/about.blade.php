@extends('layouts.app')

@section('title', 'About Me')

@section('content')
<div>
    <div class="section-header">
        <h1 class="section-title">Tentang Saya</h1>
        <p class="section-subtitle">
            Mengenal lebih dekat latar belakang, minat, dan teknologi yang saya pelajari dalam rekayasa perangkat lunak dan web development.
        </p>
    </div>

    <div class="about-grid">
        <!-- Biodata -->
        <section class="card" aria-labelledby="biodata-title">
            <h2 class="card-title" id="biodata-title">Biodata Singkat</h2>

            <div class="info-item">
                <div class="info-label">Status Akademik</div>
                <div class="info-val">Mahasiswa Semester 3 - Pemrograman Web Lanjut</div>
            </div>

            <div class="info-item">
                <div class="info-label">Fokus Pembelajaran</div>
                <div class="info-val">Web Development (PHP Laravel, Database Design, Responsive UI)</div>
            </div>

            <div class="info-item">
                <div class="info-label">Materi Praktikum Terkini</div>
                <div class="info-val">Routing, Blade Templating Engine, Named Routes, &amp; Vite Integration</div>
            </div>

            <div class="info-item">
                <div class="info-label">Tujuan Karir</div>
                <div class="info-val">Kalau bisa sih Psikolog</div>
            </div>
        </section>

        <!-- Tech stack -->
        <section class="card" aria-labelledby="stack-title">
            <h2 class="card-title" id="stack-title">Keahlian &amp; Tech Stack</h2>

            <div class="stack-group">
                <h3 class="stack-group-title">Backend &amp; Database</h3>
                <div class="badge-row" style="margin-top: 0;">
                    <span class="tech-badge">PHP 8.2</span>
                    <span class="tech-badge">Laravel Framework</span>
                    <span class="tech-badge">MySQL / SQLite</span>
                    <span class="tech-badge">RESTful API Design</span>
                </div>
            </div>

            <div class="stack-group">
                <h3 class="stack-group-title">Frontend &amp; UI</h3>
                <div class="badge-row" style="margin-top: 0;">
                    <span class="tech-badge">Blade Templating</span>
                    <span class="tech-badge">HTML5 &amp; Modern CSS</span>
                    <span class="tech-badge">JavaScript (ES6+)</span>
                    <span class="tech-badge">Vite Bundler</span>
                </div>
            </div>

            <div class="stack-group">
                <h3 class="stack-group-title">Tools &amp; Workflow</h3>
                <div class="badge-row" style="margin-top: 0;">
                    <span class="tech-badge">Git &amp; GitHub</span>
                    <span class="tech-badge">Composer</span>
                    <span class="tech-badge">VS Code / Cursor</span>
                    <span class="tech-badge">Postman</span>
                </div>
            </div>
        </section>
    </div>

    <!-- Skill -->
    @if(isset($skills) && $skills->isNotEmpty())
        <section class="page-section" aria-labelledby="skills-title">
            <h2 class="page-section-title" id="skills-title">Kompetensi</h2>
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
        </section>
    @endif

    <!-- Pengalaman -->
    <section class="page-section" aria-labelledby="experience-title">
        <h2 class="page-section-title" id="experience-title">Pengalaman &amp; Aktivitas</h2>
        @forelse($experiences ?? [] as $exp)
            @if($loop->first)<div class="ledger">@endif
            <article class="ledger-row">
                <div class="ledger-label">{{ $exp->period }}</div>
                <div class="ledger-value">
                    {{ $exp->position }}
                    <span class="ledger-sub">{{ $exp->company }}</span>
                    @if($exp->description)
                        <p>{{ $exp->description }}</p>
                    @endif
                </div>
            </article>
            @if($loop->last)</div>@endif
        @empty
            <p class="empty-note">Belum ada data pengalaman yang ditambahkan.</p>
        @endforelse
    </section>

    <!-- Filosofi -->
    <section class="page-section" aria-labelledby="philosophy-title">
        <h2 class="page-section-title" id="philosophy-title">Filosofi Belajar</h2>
        <p class="prose-text">
            sementara belum ada, tapi kalo di psikologi kayanya pengen jadi sigmund freud, tapi versi sehat.
        </p>
        <div style="margin-top: 1.5rem;">
            <a href="{{ route('education') }}" class="btn btn-primary">Lihat Riwayat Edukasi</a>
        </div>
    </section>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Education')

@section('content')
<div>
    <div class="section-header">
        <h1 class="section-title">Pendidikan &amp; Pelatihan</h1>
        <p class="section-subtitle">
            Jejak akademis, kursus, dan sertifikasi keahlian yang menjadi fondasi kompetensi dalam bidang teknologi informasi.
        </p>
    </div>

    @if($educations->isEmpty())
        <p class="empty-note">Belum ada data riwayat pendidikan.</p>
    @else
        <div class="timeline">
            @foreach($educations as $edu)
                <div class="timeline-item">
                    <div class="timeline-dot" aria-hidden="true"></div>
                    <span class="timeline-date">{{ $edu->period }}</span>
                    <h2 class="timeline-title">{{ $edu->degree }}</h2>
                    <p class="timeline-subtitle">{{ $edu->institution }}</p>
                    <div class="timeline-body">
                        @if($edu->description)
                            <p style="margin-bottom: 0.75rem;">{{ $edu->description }}</p>
                        @endif
                        @if($edu->badges)
                            <div class="badge-row" style="margin-top: 0;">
                                @foreach(explode(',', $edu->badges) as $badge)
                                    @if(trim($badge) !== '')
                                        <span class="tech-badge">{{ trim($badge) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div style="margin-top: 3.5rem;">
        <a href="{{ route('projects.index') }}" class="btn btn-primary">Lihat Hasil Proyek Portofolio</a>
    </div>
</div>
@endsection

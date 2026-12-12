@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Dashboard Administrator</h1>
            <p class="page-lead">Ringkasan data agregat, monitor status cache, dan antrean background job.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('post.contacts.index') }}" class="btn btn-secondary btn-sm">
                <span>Messages</span>
                @if($unreadContacts > 0)
                    <span class="count-bubble">{{ $unreadContacts }}</span>
                @endif
            </a>
            <a href="{{ route('post.categories.index') }}" class="btn btn-secondary btn-sm">Categories</a>
            <a href="{{ route('post.skills.index') }}" class="btn btn-secondary btn-sm">Skills</a>
            <a href="{{ route('post.experiences.index') }}" class="btn btn-secondary btn-sm">Experiences</a>
            <a href="{{ route('post.educations.index') }}" class="btn btn-secondary btn-sm">Educations</a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">Tambah Project</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <!-- Kartu statistik -->
    <div class="stat-grid">
        <x-stat-card label="Total Projects" :value="$totalProjects" color="var(--text-primary)" />
        <x-stat-card label="Published" :value="$totalPublished" color="var(--text-primary)" />
        <x-stat-card label="Draft / In Progress" :value="$totalDraft" color="var(--text-muted)" />
        <x-stat-card label="Categories" :value="$totalCategories" color="var(--text-primary)" />
        <x-stat-card label="Technologies" :value="$totalTechnologies" color="var(--text-primary)" />
        <x-stat-card label="Skills" :value="$totalSkills" color="var(--text-primary)" />
        <x-stat-card label="Total Messages" :value="$totalContacts" color="var(--text-primary)" />
        <x-stat-card label="Unread Messages" :value="$unreadContacts" color="var(--danger-text)" />
        <x-stat-card label="Pending Jobs" :value="$pendingJobs" color="var(--text-primary)" />
        <x-stat-card label="Failed Jobs" :value="$failedJobs" color="var(--danger-text)" />
    </div>

    <!-- Status cache dan queue -->
    <div class="panel-grid">
        <!-- Status cache -->
        <section class="card" aria-labelledby="cache-title">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title" id="cache-title">Monitor Status Cache</h2>
                    <span class="panel-meta">Driver: {{ config('cache.default') }}</span>
                </div>
                <form method="POST" action="{{ route('post.cache.clear') }}" class="delete-form">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Bersihkan Semua</button>
                </form>
            </div>

            <ul class="list-rows">
                @foreach($cacheStatuses as $item)
                    <li class="list-row">
                        <div class="list-row-main">
                            <span class="list-row-title">{{ $item['key'] }}</span>
                            <span class="list-row-sub">{{ $item['label'] }}</span>
                        </div>
                        <div class="list-row-actions">
                            @if($item['cached'])
                                <span class="badge-solid">HIT (Cached)</span>
                            @else
                                <span class="badge-status">MISS (Kosong)</span>
                            @endif
                            <form method="POST" action="{{ route('post.cache.clear') }}" class="delete-form">
                                @csrf
                                <input type="hidden" name="key" value="{{ $item['key'] }}">
                                <button type="submit" class="btn btn-secondary btn-sm" aria-label="Bersihkan cache {{ $item['key'] }}">Bersihkan</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <!-- Queue monitor -->
        <section class="card" aria-labelledby="queue-title">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title" id="queue-title">Monitor Antrean Queue</h2>
                    <span class="panel-meta">Connection: {{ config('queue.default') }}</span>
                </div>
                <div class="list-row-actions">
                    <form method="POST" action="{{ route('post.queue.retry') }}" class="delete-form">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" {{ $failedJobs === 0 ? 'disabled' : '' }}>Retry All</button>
                    </form>
                    <form method="POST" action="{{ route('post.queue.flush') }}" class="delete-form">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" {{ $failedJobs === 0 ? 'disabled' : '' }}>Flush Failed</button>
                    </form>
                </div>
            </div>

            <div class="mini-stats">
                <div class="mini-stat">
                    <div class="info-label">Job Pending</div>
                    <div class="mini-stat-value">{{ $pendingJobs }}</div>
                </div>
                <div class="mini-stat">
                    <div class="info-label">Job Failed</div>
                    <div class="mini-stat-value {{ $failedJobs > 0 ? 'is-danger' : '' }}">{{ $failedJobs }}</div>
                </div>
            </div>

            @if($failedJobsList->isNotEmpty())
                <div class="info-label" style="color: var(--text-primary);">Failed Jobs Terbaru:</div>
                <div>
                    @foreach($failedJobsList as $job)
                        <div class="job-failed">
                            <div class="is-danger" style="font-weight: 700; overflow-wrap: anywhere;">{{ $job->uuid }}</div>
                            <div class="text-quiet" style="overflow-wrap: anywhere;">{{ \Illuminate\Support\Str::limit($job->exception, 100) }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-quiet" style="font-size: 0.875rem;">
                    Tidak ada failed job. Jalankan <code>php artisan queue:work</code> di terminal terpisah untuk memproses job pending.
                </p>
            @endif
        </section>
    </div>

    <div class="dashboard-split-grid">
        <!-- 5 project terbaru -->
        <section class="card" aria-labelledby="latest-title">
            <div class="panel-head">
                <h2 class="panel-title" id="latest-title">5 Project Terbaru</h2>
            </div>
            @if($latestProjects->isEmpty())
                <p class="empty-note">Belum ada data project yang ditambahkan.</p>
            @else
                <ul class="list-rows">
                    @foreach($latestProjects as $p)
                        <li class="list-row">
                            <div class="list-row-lead">
                                @if($p->thumbnail)
                                    <img src="{{ asset('storage/' . $p->thumbnail) }}" alt="{{ $p->title }}" class="thumb-sm" width="48" height="36" loading="lazy">
                                @else
                                    <div class="thumb-sm is-empty" aria-hidden="true">No img</div>
                                @endif
                                <div class="list-row-main">
                                    <span class="list-row-title">{{ $p->title }}</span>
                                    <span class="list-row-sub">
                                        {{ $p->category->name ?? $p->category ?? 'Umum' }} &bull; {{ $p->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                            <div class="list-row-actions">
                                <a href="{{ route('projects.admin.show', $p->id) }}" class="btn btn-secondary btn-sm" aria-label="Lihat {{ $p->title }}">Lihat</a>
                                <a href="{{ route('projects.edit', $p->id) }}" class="btn btn-primary btn-sm" aria-label="Edit {{ $p->title }}">Edit</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <!-- Agregat project per kategori -->
        <section class="card" aria-labelledby="bycat-title">
            <div class="panel-head">
                <h2 class="panel-title" id="bycat-title">Project per Kategori</h2>
            </div>
            @if($categoriesWithCount->isEmpty())
                <p class="empty-note">Belum ada kategori terdaftar.</p>
            @else
                <ul class="list-rows">
                    @foreach($categoriesWithCount as $cat)
                        <li class="list-row">
                            <span class="list-row-title">{{ $cat->name }}</span>
                            <span class="tech-badge tabular-nums">{{ $cat->projects_count }} project</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <!-- Skill Teratas -->
    <section class="card" aria-labelledby="topskill-title" style="margin-bottom: 2rem;">
        <div class="panel-head">
            <h2 class="panel-title" id="topskill-title">Skill Teratas</h2>
            <a href="{{ route('post.skills.index') }}" class="btn btn-secondary btn-sm">Kelola Skills</a>
        </div>
        @if(($topSkills ?? collect())->isEmpty())
            <p class="empty-note">Belum ada data skill.</p>
        @else
            <ul class="skill-list">
                @foreach($topSkills as $skill)
                    <li class="skill-item">
                        <div class="skill-item-head">
                            <span>{{ $skill->name }}</span>
                            <span class="skill-level">{{ $skill->level }}%</span>
                        </div>
                        <div class="meter" aria-hidden="true"><span style="width: {{ min(100, max(0, (int) $skill->level)) }}%;"></span></div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection

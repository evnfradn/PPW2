@extends('layouts.app')

@section('title', 'Trash Project (Soft Deletes)')

@section('content')
<div>
    <div class="page-head">
        <div>
            <h1 class="page-title">Trash Data Project</h1>
            <p class="page-lead" style="max-width: 640px;">
                Project yang dihapus sementara disimpan di sini. Anda dapat memulihkannya (Restore) atau menghapusnya permanen beserta berkas gambar.
            </p>
        </div>
        <a href="{{ route('projects.admin.index') }}" class="btn btn-secondary btn-sm">Kembali ke Manajemen Project</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Kategori</th>
                    <th>Dihapus Pada</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td>
                            <strong style="color: var(--text-primary); display: block;">{{ $project->name ?? $project->title }}</strong>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $project->slug }}</span>
                        </td>
                        <td>
                            <span class="tech-badge">{{ $project->category->name ?? $project->category ?? 'Umum' }}</span>
                        </td>
                        <td class="tabular-nums" style="font-size: 0.85rem; color: var(--text-muted); white-space: nowrap;">
                            {{ $project->deleted_at?->format('d M Y, H:i') }}
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div class="list-row-actions" style="justify-content: flex-end;">
                                <form action="{{ route('projects.restore', $project->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Restore</button>
                                </form>
                                <form action="{{ route('projects.force-delete', $project->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Hapus PERMANEN project ini beserta seluruh file gambar? Tindakan ini tidak bisa dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 2.5rem; text-align: center; color: var(--text-muted); font-weight: 600;">
                            Trash kosong. Tidak ada project yang sedang dihapus sementara.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $projects->links() }}
    </div>
</div>
@endsection

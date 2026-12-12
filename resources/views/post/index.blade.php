@extends('layouts.app')

@section('title', 'Praktikum Pertemuan 8 - Seeder dan Pagination')

@section('content')
<div>
    <div class="section-header">
        <h1 class="section-title">Seeder dan Pagination</h1>
        <p class="section-subtitle">
            Halaman data postingan yang menerapkan Seeder untuk data contoh, Pagination untuk membagi halaman, pencarian judul, serta pemilihan jumlah data per halaman.
        </p>
    </div>

    <!-- Form Pencarian dan Pilihan Per Halaman -->
    <div class="card filter-panel">
        <form action="{{ route('post.index') }}" method="GET" class="inline-filter">
            <!-- Input Pencarian Judul -->
            <div class="inline-filter-grow">
                <label for="search" class="form-label">Pencarian Judul Post</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-field"
                    placeholder="Ketik judul yang ingin dicari..."
                    value="{{ request('search') }}"
                >
            </div>

            <!-- Pilihan Data Per Halaman -->
            <div class="inline-filter-fixed">
                <label for="per_page" class="form-label">Data Per Halaman</label>
                <select name="per_page" id="per_page" class="form-field">
                    <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5 baris</option>
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 baris (default)</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 baris</option>
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                @if(request('search') || (request('per_page') && request('per_page') != 10))
                    <a href="{{ route('post.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Post -->
    <div class="table-container">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 70px; text-align: center;">No</th>
                    <th style="width: 280px;">Judul Post</th>
                    <th>Deskripsi</th>
                    <th style="width: 180px;">Tanggal Dibuat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td class="tabular-nums" style="text-align: center; font-weight: 700; color: var(--text-primary);">
                            {{ $posts->firstItem() + $loop->index }}
                        </td>
                        <td style="font-weight: 700; color: var(--text-primary);">
                            {{ $post->title }}
                        </td>
                        <td>
                            {{ $post->description }}
                        </td>
                        <td class="tabular-nums" style="font-size: 0.85rem; color: var(--text-muted);">
                            {{ $post->created_at ? $post->created_at->format('d M Y H:i') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
                            Tidak ada data post yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginasi -->
    <div class="page-info tabular-nums">
        Halaman : {{ $posts->currentPage() }} <br>
        Jumlah Data : {{ $posts->total() }} <br>
        Data Per Halaman : {{ $posts->perPage() }}
    </div>

    <div class="pagination-wrap">
        {{ $posts->links() }}
    </div>
</div>
@endsection

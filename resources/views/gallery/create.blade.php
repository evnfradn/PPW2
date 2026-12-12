@extends('layouts.app')

@section('title', 'Tambah Foto Gallery')

@section('content')
<div class="form-container">
    <div class="page-head">
        <h1 class="page-title">Tambah Foto Gallery</h1>
        <a href="{{ route('gallery.index') }}" class="btn btn-secondary btn-sm">Batal &amp; Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" class="stack-form">
            @csrf

            @include('gallery.partials.form')

            <div class="form-actions">
                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Foto</button>
            </div>
        </form>
    </div>
</div>
@endsection

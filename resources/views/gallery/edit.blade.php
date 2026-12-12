@extends('layouts.app')

@section('title', 'Edit Foto Gallery')

@section('content')
<div class="form-container">
    <div class="page-head">
        <h1 class="page-title">Edit Foto Gallery</h1>
        <a href="{{ route('gallery.index') }}" class="btn btn-secondary btn-sm">Batal &amp; Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="stack-form">
            @csrf
            @method('PUT')

            @include('gallery.partials.form')

            <div class="form-actions">
                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

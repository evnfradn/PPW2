@extends('layouts.app')

@section('title', 'Hubungi Saya')

@section('content')
<div style="max-width: 680px;">
    <div class="section-header">
        <h1 class="section-title">Hubungi Saya</h1>
        <p class="section-subtitle">
            Kirimkan pesan, pertanyaan, atau tawaran kolaborasi melalui formulir di bawah ini.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <form action="{{ route('contact.store') }}" method="POST" class="stack-form">
            @csrf

            <!-- Input Nama -->
            <div>
                <label for="name" class="form-label">
                    Nama Lengkap <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-field"
                    value="{{ old('name') }}"
                    placeholder="Nama Anda"
                    autocomplete="name"
                >
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Email -->
            <div>
                <label for="email" class="form-label">
                    Alamat Email <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-field"
                    value="{{ old('email') }}"
                    placeholder="email@example.com"
                    autocomplete="email"
                >
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Subjek -->
            <div>
                <label for="subject" class="form-label">Subjek Pesan (Opsional)</label>
                <input
                    type="text"
                    name="subject"
                    id="subject"
                    class="form-field"
                    value="{{ old('subject') }}"
                    placeholder="Contoh: Tawaran Kolaborasi Proyek"
                >
                @error('subject')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Pesan -->
            <div>
                <label for="message" class="form-label">
                    Isi Pesan <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <textarea
                    name="message"
                    id="message"
                    rows="5"
                    class="form-field"
                    placeholder="Tuliskan pesan Anda secara lengkap (minimal 10 karakter)..."
                >{{ old('message') }}</textarea>
                @error('message')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-footer">
                <span class="form-hint">
                    Formulir ini dilindungi rate limiting (maksimal 3 pengiriman/menit).
                </span>
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </div>
        </form>
    </div>
</div>
@endsection

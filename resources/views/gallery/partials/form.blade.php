@php($item = $gallery ?? null)

<div>
    <label for="title" class="form-label">
        Judul <span class="required-mark" aria-hidden="true">*</span>
    </label>
    <input type="text" id="title" name="title" class="form-field" maxlength="255" value="{{ old('title', $item?->title) }}" placeholder="Judul foto">
    @error('title')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="form-label">
        Deskripsi <span class="required-mark" aria-hidden="true">*</span>
    </label>
    <textarea id="description" name="description" rows="5" class="form-field" placeholder="Ceritakan isi foto ini...">{{ old('description', $item?->description) }}</textarea>
    @error('description')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div>
    @if($item)
        <span class="form-label">Foto Saat Ini</span>
        <div class="current-thumb">
            <img src="{{ $item->picture_url }}" alt="{{ $item->title }}" width="120" height="72">
            <span class="form-hint">Foto lama otomatis dihapus dari penyimpanan jika kamu mengunggah foto baru.</span>
        </div>
    @endif

    <label for="picture" class="form-label">
        @if($item)
            Ganti Foto (Opsional, JPG, PNG, atau WebP, maks 2 MB)
        @else
            File Foto (JPG, PNG, atau WebP, maks 2 MB) <span class="required-mark" aria-hidden="true">*</span>
        @endif
    </label>
    <input type="file" id="picture" name="picture" accept="image/jpeg,image/png,image/webp" class="form-field">
    @error('picture')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

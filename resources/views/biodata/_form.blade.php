@csrf

@php
    $fotoModel = $biodatum ?? $biodata ?? null;
@endphp

<div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $fotoModel->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nim" class="form-label">NIM</label>
    <input type="text" id="nim" name="nim" class="form-control @error('nim') is-invalid @enderror"
           value="{{ old('nim', $fotoModel->nim ?? '') }}">
    @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $fotoModel->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="foto" class="form-label">Foto</label>
    <input type="file" id="foto" name="foto" accept="image/*"
           class="form-control @error('foto') is-invalid @enderror">
    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror

    @if (!empty($fotoModel?->foto))
        <img src="{{ $fotoModel->foto_url }}" class="img-thumbnail mt-2" style="max-height:120px" alt="Foto saat ini">
    @endif
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('biodata.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
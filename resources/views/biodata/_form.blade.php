@csrf

<div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $biodatum->nama ?? $biodata->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nim" class="form-label">NIM</label>
    <input type="text" id="nim" name="nim" class="form-control @error('nim') is-invalid @enderror"
           value="{{ old('nim', $biodatum->nim ?? $biodata->nim ?? '') }}">
    @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $biodatum->deskripsi ?? $biodata->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="foto" class="form-label">Foto</label>
    <input type="file" id="foto" name="foto" accept="image/*"
           class="form-control @error('foto') is-invalid @enderror">
    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror

    @php $fotoSaatIni = $biodatum->foto ?? $biodata->foto ?? null; @endphp
    @if (!empty($fotoSaatIni))
        <img src="{{ asset('storage/'.$fotoSaatIni) }}" class="img-thumbnail mt-2" style="max-height:120px" alt="Foto saat ini">
    @endif
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('biodata.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
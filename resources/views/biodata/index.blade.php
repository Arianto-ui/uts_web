@extends('layouts.app')

@section('content')
<div class="row g-3">

    {{-- Kartu tambah --}}
    <div class="col-md-4">
        <div class="card card-biodata card-tambah h-100 d-flex">
            <a href="{{ route('biodata.create') }}" class="btn-tambah" title="Tambah biodata">+</a>
        </div>
    </div>

    {{-- Daftar biodata --}}
    @foreach ($biodatas as $b)
        @php
            $fotoUrl = 'https://placehold.co/600x600?text=No+Foto';

            if (!empty($b->foto)) {
                $path = str_replace('\\', '/', trim($b->foto));

                if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
                    $fotoUrl = $path;
                } elseif (preg_match('/^[A-Za-z]:\//', $path)) {
                    // Jika pernah tersimpan path Windows (C:/... atau D:/...), arahkan ke file dengan nama sama di storage/foto
                    $fotoUrl = asset('storage/foto/' . basename($path));
                } else {
                    $cleanPath = ltrim($path, '/');
                    if (\Illuminate\Support\Str::startsWith($cleanPath, 'storage/')) {
                        $fotoUrl = asset($cleanPath);
                    } elseif (\Illuminate\Support\Str::startsWith($cleanPath, 'public/')) {
                        $fotoUrl = asset('storage/' . \Illuminate\Support\Str::after($cleanPath, 'public/'));
                    } else {
                        $fotoUrl = asset('storage/' . $cleanPath);
                    }
                }
            }
        @endphp

        <div class="col-md-4">
            <div class="card card-biodata h-100">
                <img
                    src="{{ $fotoUrl }}"
                    alt="Foto {{ $b->nama }}"
                    class="foto"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='https://placehold.co/600x600?text=Foto+Tidak+Ditemukan';"
                >
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold mb-1">{{ $b->nama }}</h5>
                    <p class="text-muted small mb-1">{{ $b->nim }}</p>
                    <p class="deskripsi mb-3">{{ $b->deskripsi }}</p>

                    <div class="aksi d-flex gap-2 mt-auto">
                        <a href="{{ route('biodata.edit', $b) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form action="{{ route('biodata.destroy', $b) }}" method="POST"
                              onsubmit="return confirm('Hapus biodata ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection
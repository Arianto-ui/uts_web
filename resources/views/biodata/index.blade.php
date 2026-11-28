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
    @foreach ($biodatas as $item)
    @php
        $fotoUrl = 'https://placehold.co/600x600?text=No+Foto';

        if (!empty($item->foto)) {
            $path = str_replace('\\', '/', trim($item->foto));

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
                alt="Foto {{ $item->nama }}"
                class="foto"
                loading="lazy"
                onerror="this.onerror=null;this.src='https://placehold.co/600x600?text=Foto+Tidak+Ditemukan';"
            >
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold mb-1">{{ $item->nama }}</h5>
                <p class="text-muted small mb-1">{{ $item->nim }}</p>
                <p class="deskripsi mb-3">{{ $item->deskripsi }}</p>

                <div class="aksi d-flex gap-2 mt-auto">
                    {{-- Tombol Edit --}}
                    <a href="{{ route('biodata.edit', $item) }}" class="btn btn-primary btn-sm">Edit</a>

                    {{-- Form Hapus --}}
                    <form action="{{ route('biodata.destroy', $item) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

</div>
@endsection
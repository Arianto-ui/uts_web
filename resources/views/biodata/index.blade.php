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
        <div class="col-md-4">
            <div class="card card-biodata h-100">
                <img class="foto" alt="Foto {{ $b->nama }}"
                     src="{{ $b->foto ? asset('storage/'.$b->foto) : 'https://placehold.co/600x600?text=No+Foto' }}">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-1">{{ $b->nama }}</h5>
                    <p class="deskripsi">{{ $b->nim }} {{ $b->deskripsi }}</p>

                    <div class="aksi d-flex gap-2">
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

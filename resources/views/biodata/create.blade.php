@extends('layouts.app')

@section('title', 'Tambah Biodata')

@section('content')
<div class="card card-body border-0 shadow-sm col-md-8 mx-auto">
    <h4 class="mb-3">Tambah Biodata</h4>
    <form action="{{ route('biodata.store') }}" method="POST" enctype="multipart/form-data">
        @include('biodata._form')
    </form>
</div>
@endsection

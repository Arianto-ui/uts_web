@extends('layouts.app')

@section('title', 'Edit Biodata')

@section('content')
<div class="card card-body border-0 shadow-sm col-md-8 mx-auto">
    <h4 class="mb-3">Edit Biodata</h4>
    <form action="{{ route('biodata.update', $biodata) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('biodata._form')
    </form>
</div>
@endsection

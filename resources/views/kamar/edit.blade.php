@extends('layouts.admin')
@section('title', 'Edit Data Kamar')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Edit Data Kamar Hotel ({{ $kamar->kode }})</h5>
        <form action="{{ route('kamar.update', $kamar->id_hotel) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('kamar._form')
        </form>
    </div>
</div>
@endsection

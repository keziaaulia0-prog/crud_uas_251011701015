@extends('layouts.admin')
@section('title', 'Tambah Data Kamar')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Data Kamar Hotel</h5>
        <form action="{{ route('kamar.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('kamar._form')
        </form>
    </div>
</div>
@endsection

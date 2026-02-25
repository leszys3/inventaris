@extends('super_admin.layout')

@section('title','Edit Kategori')

@section('content')
<h4 class="fw-bold mb-3">Edit Kategori</h4>

@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="stat-card">
    <form method="POST" action="{{ route('super.admin.kategori.update', $kategori->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $kategori->nama) }}" required>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('super.admin.kategori.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Form Permohonan Barang</h2>

    <form method="POST" action="#">
        @csrf

        <div class="mb-3">
            <label>Nama Pemohon</label>
            <input type="text" class="form-control" name="nama" required>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" class="form-control" name="barang" required>
        </div>

        <div class="mb-3">
            <label>Keperluan</label>
            <textarea class="form-control" name="keperluan" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Kirim Permohonan
        </button>
    </form>
</div>
@endsection

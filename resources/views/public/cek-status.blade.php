@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Cek Status Permohonan</h2>

    <form method="POST" action="#">
        @csrf

        <div class="mb-3">
            <label>Kode Permohonan</label>
            <input type="text" class="form-control" name="kode" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Cek Status
        </button>
    </form>
</div>
@endsection

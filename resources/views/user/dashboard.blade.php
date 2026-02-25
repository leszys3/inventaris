@extends('layouts.admin')

@section('content')

<div class="card p-5 shadow-sm border-0">
    <h3>Dashboard User</h3>
    <p class="text-muted">
        Selamat datang di Sistem Inventaris DIVTIK BAGJIANSIS.
    </p>

    <a href="{{ route('permohonan') }}" class="btn btn-primary mt-3">
        Ajukan Permohonan
    </a>
</div>

@endsection

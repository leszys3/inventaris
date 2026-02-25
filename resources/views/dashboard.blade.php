@extends('layouts.super_admin')

@section('content')

<h4 class="mb-4 fw-bold">Dashboard Super Admin</h4>

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card card-modern p-4">
            <h6>Total User</h6>
            <h2>{{ $totalUser }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-modern p-4">
            <h6>Total Admin</h6>
            <h2>{{ $totalAdmin }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-modern p-4">
            <h6>Total Barang</h6>
            <h2>{{ $totalBarang }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-modern p-4">
            <h6>Total Permohonan</h6>
            <h2>{{ $totalPermohonan }}</h2>
        </div>
    </div>

</div>

@endsection

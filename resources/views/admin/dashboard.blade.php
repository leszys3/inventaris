@extends('layouts.admin')

@section('content')

<div class="row">

    <div class="col-md-4 mb-4">
        <div class="card p-4 shadow-sm border-0">
            <h6 class="text-muted">Total Barang</h6>
            <h2 class="fw-bold">{{ $totalBarang }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card p-4 shadow-sm border-0">
            <h6 class="text-muted">Total Permohonan</h6>
            <h2 class="fw-bold">{{ $totalPermohonan }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card p-4 shadow-sm border-0">
            <h6 class="text-muted">Permohonan Pending</h6>
            <h2 class="fw-bold text-warning">{{ $pending }}</h2>
        </div>
    </div>

</div>

@endsection

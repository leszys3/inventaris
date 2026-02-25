@extends('layouts.admin')

@section('content')

<h4 class="fw-bold mb-4">Dashboard Admin</h4>

<div class="row">

    {{-- TOTAL BARANG --}}
    <div class="col-md-3 mb-4">
        <div class="card card-dashboard p-4 text-center">
            <h6>Total Barang</h6>
            <h3>{{ \App\Models\Barang::count() }}</h3>
        </div>
    </div>

    {{-- BARANG BAIK --}}
    <div class="col-md-3 mb-4">
        <div class="card card-dashboard p-4 text-center">
            <h6>Barang Baik</h6>
            <h3>{{ \App\Models\Barang::where('status','Baik')->count() }}</h3>
        </div>
    </div>

    {{-- BARANG DIPINJAM --}}
    <div class="col-md-3 mb-4">
        <div class="card card-dashboard p-4 text-center">
            <h6>Barang Dipinjam</h6>
            <h3>{{ \App\Models\Barang::where('status','Dipinjam')->count() }}</h3>
        </div>
    </div>

    {{-- PERMOHONAN PENDING --}}
    <div class="col-md-3 mb-4">
        <div class="card card-dashboard p-4 text-center">
            <h6>Permohonan Pending</h6>
            <h3>{{ \App\Models\Permohonan::where('status','Pending')->count() }}</h3>
        </div>
    </div>

</div>


<hr class="my-4">


{{-- ACTIVITY LOG TERBARU --}}
<h5 class="fw-bold mb-3">Aktivitas Terbaru</h5>

<div class="card card-dashboard p-3">
    <table class="table table-borderless">
        <thead>
            <tr>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\ActivityLog::latest()->take(5)->get() as $log)
                <tr>
                    <td>{{ $log->user->name ?? '-' }}</td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->created_at->diffForHumans() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
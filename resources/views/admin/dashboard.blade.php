@extends('admin.layout')

@section('content')

<style>
/* bikin card bisa diklik tanpa ngerusak tampilan */
.kpi-link{
    text-decoration:none;
    color:inherit;
    display:block;
}
.kpi-link .card{
    cursor:pointer;
    transition:.2s;
    height:100%; /* ✅ biar semua kotak rata tinggi */
}
.kpi-link .card:hover{
    transform: translateY(-2px);
}
/* ✅ Biar kotak KPI lebih jelas di mode terang */
.card-dashboard{
  border: 1px solid rgba(11,44,82,.18) !important;
  box-shadow: 0 10px 25px rgba(0,0,0,.08) !important;
  background: rgba(255,255,255,.98) !important;
}

/* ✅ Hover halus */
.kpi-link .card:hover{
  box-shadow: 0 14px 34px rgba(0,0,0,.14) !important;
  border-color: rgba(11,44,82,.30) !important;
}

/* ✅ Biar angka/title lebih kontras */
.card-dashboard h6{
  color:#0B2C52;
  font-weight:800;
}
.card-dashboard h3{
  color:#0B2C52;
  font-weight:900;
}
</style>

<h4 class="fw-bold mb-4">Dashboard Admin</h4>

{{-- ✅ GRID RAPiH: 1 kolom (HP), 2 kolom (tablet), 3 kolom (laptop/desktop) --}}
<div class="row g-4 row-cols-1 row-cols-md-2 row-cols-xl-3 justify-content-center">

    {{-- TOTAL BARANG --}}
    <div class="col">
        <a class="kpi-link" href="{{ route('admin.barang.index') }}">
            <div class="card card-dashboard p-4 text-center">
                <h6>Total Barang</h6>
                <h3>{{ \App\Models\Barang::count() }}</h3>
            </div>
        </a>
    </div>

    {{-- BARANG BAIK --}}
    <div class="col">
        <a class="kpi-link" href="{{ route('admin.barang.index', ['status' => 'Baik']) }}">
            <div class="card card-dashboard p-4 text-center">
                <h6>Barang Baik</h6>
                <h3>{{ \App\Models\Barang::where('status','Baik')->count() }}</h3>
            </div>
        </a>
    </div>

    {{-- BARANG DIPINJAM --}}
    <div class="col">
        <a class="kpi-link" href="{{ route('admin.barang.index', ['status' => 'Dipinjam']) }}">
            <div class="card card-dashboard p-4 text-center">
                <h6>Barang Dipinjam</h6>
                <h3>{{ \App\Models\Barang::where('status','Dipinjam')->count() }}</h3>
            </div>
        </a>
    </div>

    {{-- ✅ BARANG RUSAK --}}
    <div class="col">
        <a class="kpi-link" href="{{ route('admin.barang.index', ['status' => 'Rusak']) }}">
            <div class="card card-dashboard p-4 text-center">
                <h6>Barang Rusak</h6>
                <h3>{{ \App\Models\Barang::where('status','Rusak')->count() }}</h3>
            </div>
        </a>
    </div>

    {{-- PERMOHONAN PENDING --}}
    <div class="col">
        <a class="kpi-link" href="{{ route('admin.permohonan.index', ['status' => 'Pending']) }}">
            <div class="card card-dashboard p-4 text-center">
                <h6>Permohonan Pending</h6>
                <h3>{{ \App\Models\Permohonan::where('status','Pending')->count() }}</h3>
            </div>
        </a>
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
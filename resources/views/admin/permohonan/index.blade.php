@extends('layouts.admin')

@section('content')

<div class="card p-4 shadow-sm">

    <h4 class="mb-4">Data Permohonan</h4>

    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Lama Pinjam</th>
                <th>Status</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $req)
            <tr>
                <td>
                    <strong>{{ $req->nama }}</strong><br>
                    <small class="text-muted">{{ $req->nrp }}</small>
                </td>

                <td>{{ $req->item->name }}</td>

                <td>{{ $req->jumlah }}</td>

                <td>{{ $req->lama_pinjam }}</td>

                <td>
                    @if($req->status == 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @elseif($req->status == 'approved')
                        <span class="badge bg-success">Disetujui</span>
                    @else
                        <span class="badge bg-danger">Ditolak</span>
                    @endif
                </td>

                <td>
                    @if($req->status == 'pending')

                        <form action="{{ route('permohonan.approve',$req->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">
                                Approve
                            </button>
                        </form>

                        <form action="{{ route('permohonan.reject',$req->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-danger">
                                Reject
                            </button>
                        </form>

                    @else
                        <span class="text-muted">Selesai</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection

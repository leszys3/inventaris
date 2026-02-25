<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Permohonan | DIVTIK BAGJIANSIS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#F4F7FA; font-family:Segoe UI;">

<div class="container mt-5">
    <div class="card p-4 shadow-sm col-md-8 mx-auto">

        <h3 class="mb-4 text-center">Status Permohonan</h3>

        @if(count($data) == 0)
            <div class="alert alert-danger text-center">
                Data tidak ditemukan.
            </div>
        @else

        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Lama Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $req)
                <tr>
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
                </tr>
                @endforeach
            </tbody>
        </table>

        @endif

        <div class="text-center mt-4">
            <a href="/" class="btn btn-secondary">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

</body>
</html>

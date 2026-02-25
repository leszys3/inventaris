<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Barang Inventaris</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
--biru-utama:#0B2C52;
--biru-gelap:#071A33;
--abu:#f4f6f9;
}

body{
font-family:"Segoe UI", Arial, sans-serif;
background:var(--abu);
margin:0;
}

/* HEADER */
.page-header{
background:linear-gradient(135deg,#0a2442,#0f355d);
color:white;
padding:70px 0;
text-align:center;
}

.page-header h2{
font-weight:600;
letter-spacing:.5px;
}

/* CARD */
.card-custom{
border:none;
border-radius:18px;
box-shadow:0 10px 30px rgba(0,0,0,.08);
animation:fadeUp .8s ease forwards;
opacity:0;
transform:translateY(30px);
}

/* TABLE */
.table thead{
background:var(--biru-utama);
color:white;
}

.table tbody tr{
transition:all .25s ease;
}

.table tbody tr:hover{
background:#eef3f9;
transform:scale(1.01);
}

/* IMAGE */
.table img{
border-radius:10px;
transition:.3s;
}

.table img:hover{
transform:scale(1.1);
}

/* BADGE STATUS */
.badge-status{
padding:6px 12px;
border-radius:50px;
font-weight:500;
font-size:12px;
}

.badge-baik{
background:#1e7e34;
color:white;
}

.badge-rusak{
background:#c82333;
color:white;
}

.badge-dipinjam{
background:#ffc107;
color:#000;
}

/* ANIMATION */
@keyframes fadeUp{
to{
opacity:1;
transform:translateY(0);
}
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="page-header">
<div class="container">
<h2>Daftar Barang Inventaris</h2>
<p class="mt-2 mb-0">Informasi lengkap barang DIVTIK BAGJIANSIS</p>
</div>
</div>

<!-- CONTENT -->
<div class="container py-5">

<div class="card card-custom">
<div class="card-body">

<div class="table-responsive">
<table class="table align-middle text-center">

<thead>
<tr>
<th>No</th>
<th>Gambar</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Kategori</th>
<th>Pemilik</th>
<th>Jabatan</th>
<th>Stok</th>
<th>Status</th>
</tr>
</thead>

<tbody>
@forelse($barang as $index => $item)
<tr>

<td>{{ $index + 1 }}</td>

<td>
<img 
src="{{ $item->gambar ? asset('uploads/barang/'.$item->gambar) : 'https://via.placeholder.com/70' }}"
width="70"
style="object-fit:cover;">
</td>

<td>{{ $item->kode }}</td>

<td class="text-start fw-semibold">
{{ $item->nama }}
</td>

<td>{{ $item->kategori }}</td>

<td>{{ $item->pemilik ?? '-' }}</td>

<td>{{ $item->jabatan ?? '-' }}</td>

<td>
@if($item->stok > 0)
<span class="badge bg-success">{{ $item->stok }}</span>
@else
<span class="badge bg-danger">Habis</span>
@endif
</td>

<td>
@if($item->status == 'Baik')
<span class="badge-status badge-baik">Baik</span>

@elseif($item->status == 'Rusak')
<span class="badge-status badge-rusak">Rusak</span>

@elseif($item->status == 'Dipinjam')
<span class="badge-status badge-dipinjam">Dipinjam</span>
@endif
</td>

</tr>
@empty
<tr>
<td colspan="9" class="text-center py-4">
Belum ada data barang.
</td>
</tr>
@endforelse
</tbody>

</table>
</div>

</div>
</div>

</div>

</body>
</html>

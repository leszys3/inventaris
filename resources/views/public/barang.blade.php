@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Daftar Barang</h2>
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Laptop</td>
                <td>Elektronik</td>
                <td>Baik</td>
                <td>Tersedia</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

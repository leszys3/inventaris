@extends('layouts.super_admin')

@section('content')

<h3 class="mb-4 fw-bold">Manajemen Admin</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card p-4 shadow-sm mb-4">
    <h5 class="mb-3">Tambah Admin</h5>

    <form method="POST" action="{{ route('super.admin.users.store') }}">
        @csrf

        <div class="row">
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Nama" required>
            </div>

            <div class="col-md-4">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="col-md-4">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
        </div>

        <button class="btn btn-primary mt-3">Tambah Admin</button>
    </form>
</div>

<div class="card p-4 shadow-sm">
    <h5 class="mb-3">Daftar Admin</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($admins as $admin)
            <tr>
                <td>{{ $admin->name }}</td>
                <td>{{ $admin->email }}</td>
                <td>
                    <form method="POST" action="{{ route('super.admin.users.delete',$admin->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3">Belum ada admin.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

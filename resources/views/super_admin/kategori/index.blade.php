 @extends('super_admin.layout')

@section('title','Kategori Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-1">Kategori Barang</h4>
        <small class="text-muted">Kelola kategori untuk inventaris</small>
    </div>
    <a href="{{ route('super.admin.kategori.create') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="stat-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:80px;">No</th>
                    <th>Nama</th>
                    <th style="width:180px;" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $i => $k)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td class="fw-semibold">{{ $k->nama }}</td>
                        <td class="text-end">
                            <a href="{{ route('super.admin.kategori.edit', $k->id) }}" class="btn btn-sm btn-outline-secondary">
                                Edit
                            </a>
                            <form action="{{ route('super.admin.kategori.delete', $k->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus kategori ini?')" class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
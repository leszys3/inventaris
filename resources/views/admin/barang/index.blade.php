@extends('layouts.admin')

@section('content')

<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Manajemen Barang</h4>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addModal">
            + Tambah Barang
        </button>
    </div>

    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>
                    @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}"
                             width="70"
                             class="rounded shadow-sm">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </td>

                <td>
                    <strong>{{ $item->name }}</strong><br>
                    <small class="text-muted">{{ $item->description }}</small>
                </td>

                <td>{{ $item->category->name }}</td>

                <td>
                    @if($item->stock > 10)
                        <span class="badge bg-success">{{ $item->stock }}</span>
                    @elseif($item->stock > 0)
                        <span class="badge bg-warning text-dark">{{ $item->stock }}</span>
                    @else
                        <span class="badge bg-danger">Habis</span>
                    @endif
                </td>

                <td>
                    <form action="{{ route('barang.destroy',$item->id) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Hapus barang ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>


<!-- MODAL TAMBAH BARANG -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('barang.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5>Tambah Barang</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="name"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="category_id"
                                class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stock"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="description"
                                  class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Upload Gambar</label>
                        <input type="file"
                               name="image"
                               class="form-control"
                               onchange="previewImage(event)">
                        <img id="preview"
                             class="mt-3 rounded shadow-sm"
                             width="120"
                             style="display:none;">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<script>
function previewImage(event){
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
</script>

@endsection

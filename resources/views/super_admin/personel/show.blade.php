@extends('super_admin.layout')

@section('title','Personel')

@section('content')

{{-- Fix khusus halaman ini (modal + dark mode text) --}}
<style>
/* Supaya modal selalu di atas dashboard-wrapper yang pakai blur */
.modal { z-index: 20000 !important; }
.modal-backdrop { z-index: 19999 !important; }

/* Dark mode untuk modal bootstrap */
body.dark .modal-content{
  background:#1e293b;
  color:#f8fafc;
  border:1px solid rgba(255,255,255,.08);
}
body.dark .modal-header,
body.dark .modal-footer{
  border-color: rgba(255,255,255,.08);
}
body.dark .form-control{
  background:#0f172a;
  border-color:#334155;
  color:#f8fafc;
}
body.dark .form-control::placeholder{
  color:#94a3b8;
}
body.dark .btn-close{
  filter: invert(1) grayscale(100%);
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1">Manajemen Personel</h4>
    <small class="text-muted">Kelola data personel dan akses admin.</small>
  </div>

  {{-- Tombol tambah ADMIN saja --}}
  <button class="btn btn-primary btn-sm"
          data-bs-toggle="modal"
          data-bs-target="#modalTambahAdmin">
    <i class="bi bi-plus-circle"></i> Tambah Admin
  </button>
</div>

{{-- Alerts --}}
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="stat-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Pangkat</th>
          <th>Email</th>
          <th>Role</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($personel as $p)
          <tr>
            <td class="fw-semibold">{{ $p->name }}</td>
            <td>{{ $p->pangkat ?? '-' }}</td>
            <td>{{ $p->email }}</td>
            <td>
              @if($p->role === 'super_admin')
                <span class="badge bg-warning text-dark">Super Admin</span>
              @elseif($p->role === 'admin')
                <span class="badge bg-primary">Admin</span>
              @else
                <span class="badge bg-success">User</span>
              @endif
            </td>
            <td class="text-end">
              <a href="{{ route('super.admin.personel.show', $p->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-eye"></i>
              </a>

              <a href="{{ route('super.admin.personel.edit', $p->id) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil-square"></i>
              </a>

              {{-- Role hanya untuk non super_admin --}}
              @if($p->role !== 'super_admin')
                <form action="{{ route('super.admin.personel.role', $p->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('PUT')
                  <input type="hidden" name="role" value="{{ $p->role === 'admin' ? 'user' : 'admin' }}">
                  <button type="submit" class="btn btn-outline-warning btn-sm"
                          title="Toggle Admin/User">
                    <i class="bi bi-arrow-repeat"></i>
                  </button>
                </form>

                <form action="{{ route('super.admin.personel.delete', $p->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus personel ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ================= MODAL TAMBAH ADMIN ================= --}}
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold">Tambah Admin</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('super.admin.personel.store') }}" method="POST">
        @csrf
        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="form-control @if($errors->createAdmin->has('name')) is-invalid @endif"
                   placeholder="Nama lengkap" required>
            @if($errors->createAdmin->has('name'))
              <div class="invalid-feedback">{{ $errors->createAdmin->first('name') }}</div>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">Pangkat</label>
            <input type="text"
                   name="pangkat"
                   value="{{ old('pangkat') }}"
                   class="form-control @if($errors->createAdmin->has('pangkat')) is-invalid @endif"
                   placeholder="Contoh: AKP / AKBP / dst">
            @if($errors->createAdmin->has('pangkat'))
              <div class="invalid-feedback">{{ $errors->createAdmin->first('pangkat') }}</div>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @if($errors->createAdmin->has('email')) is-invalid @endif"
                   placeholder="admin@domain.go.id" required>
            @if($errors->createAdmin->has('email'))
              <div class="invalid-feedback">{{ $errors->createAdmin->first('email') }}</div>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control @if($errors->createAdmin->has('password')) is-invalid @endif"
                   placeholder="Minimal 8 karakter" required>
            @if($errors->createAdmin->has('password'))
              <div class="invalid-feedback">{{ $errors->createAdmin->first('password') }}</div>
            @endif
          </div>

          <div class="mb-2">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password" required>
          </div>

          <small class="text-muted d-block mt-2">
            Admin yang dibuat <b>bisa langsung login</b> dan masuk Dashboard Admin.
          </small>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check2-circle"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Auto-open modal kalau validasi tambah admin error --}}
@if($errors->createAdmin->any())
<script>
document.addEventListener('DOMContentLoaded', function(){
  const el = document.getElementById('modalTambahAdmin');
  if(el && window.bootstrap){
    new bootstrap.Modal(el).show();
  }
});
</script>
@endif

@endsection
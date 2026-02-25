@extends('super_admin.layout')

@section('title','Manajemen Admin')

@section('content')

<style>
/* Modal selalu di atas dashboard-wrapper */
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
body.dark .form-control, body.dark .form-select{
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

/* Dark mode table kontras */
body.dark .table{ color:#e2e8f0; }
body.dark .table thead th{ color:#f8fafc; }
body.dark .table td, body.dark .table th{ border-color: rgba(255,255,255,.10) !important; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1">Manajemen Admin &amp; Super Admin</h4>
    <small class="text-muted">Kelola data admin dan akses admin.</small>
  </div>

  <button class="btn btn-primary btn-sm"
          data-bs-toggle="modal"
          data-bs-target="#modalTambahAdmin">
    <i class="bi bi-plus-circle"></i> Tambah
  </button>
</div>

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
          <th>NRP</th> {{-- ✅ TAMBAH --}}
          <th>Email</th>
          <th>Role</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($personel as $p)
          <tr>
            <td class="fw-semibold">{{ $p->name }}</td>
            <td>{{ $p->pangkat ?? '-' }}</td>
            <td>{{ $p->nrp ?? '-' }}</td> {{-- ✅ TAMBAH --}}
            <td>{{ $p->email }}</td>
            <td>
              @if($p->role === 'super_admin')
                <span class="badge bg-warning text-dark">Super Admin</span>
              @else
                <span class="badge bg-primary">Admin</span>
              @endif
            </td>
            <td class="text-end">
              <a href="{{ route('super.admin.personel.edit', $p->id) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                <i class="bi bi-pencil-square"></i>
              </a>

              @if($p->role !== 'super_admin')
                <form action="{{ route('super.admin.personel.delete', $p->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus akun admin ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted py-4">
              Belum ada data admin.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- ================= MODAL TAMBAH ADMIN ================= --}}
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold">Tambah Admin / Super Admin</h6>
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

          {{-- ✅ TAMBAH INPUT NRP --}}
          <div class="mb-3">
            <label class="form-label">NRP</label>
            <input type="text"
                   name="nrp"
                   value="{{ old('nrp') }}"
                   class="form-control @if($errors->createAdmin->has('nrp')) is-invalid @endif"
                   placeholder="Masukkan NRP">
            @if($errors->createAdmin->has('nrp'))
              <div class="invalid-feedback">{{ $errors->createAdmin->first('nrp') }}</div>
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
            <label class="form-label">Role</label>
            <select name="role"
                    class="form-select @if($errors->createAdmin->has('role')) is-invalid @endif"
                    required>
              <option value="admin" {{ old('role')==='admin' ? 'selected' : '' }}>Admin</option>
              <option value="super_admin" {{ old('role')==='super_admin' ? 'selected' : '' }}>Super Admin</option>
            </select>
            @if($errors->createAdmin->has('role'))
              <div class="invalid-feedback">{{ $errors->createAdmin->first('role') }}</div>
            @endif
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <input type="password"
                     name="password"
                     id="createPassword"
                     class="form-control @if($errors->createAdmin->has('password')) is-invalid @endif"
                     placeholder="Minimal 8 karakter" required>
              <button class="btn btn-outline-secondary" type="button" onclick="togglePass('createPassword', this)">
                <i class="bi bi-eye"></i>
              </button>
              @if($errors->createAdmin->has('password'))
                <div class="invalid-feedback d-block">{{ $errors->createAdmin->first('password') }}</div>
              @endif
            </div>
          </div>

          <div class="mb-2">
            <label class="form-label">Konfirmasi Password</label>
            <div class="input-group">
              <input type="password"
                     name="password_confirmation"
                     id="createPassword2"
                     class="form-control"
                     placeholder="Ulangi password" required>
              <button class="btn btn-outline-secondary" type="button" onclick="togglePass('createPassword2', this)">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <small class="text-muted d-block mt-2">
            Akun yang dibuat <b>bisa langsung login</b>.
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

<script>
function togglePass(inputId, btn){
  const input = document.getElementById(inputId);
  const icon = btn.querySelector('i');
  if(input.type === 'password'){
    input.type = 'text';
    icon.className = 'bi bi-eye-slash';
  }else{
    input.type = 'password';
    icon.className = 'bi bi-eye';
  }
}
</script>

@endsection
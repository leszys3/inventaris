@extends('super_admin.layout')

@section('title','Edit Admin')

@section('content')

<style>
/* Dark mode form kontras */
body.dark .form-control, body.dark .form-select{
  background:#0f172a;
  border-color:#334155;
  color:#f8fafc;
}
body.dark .form-control::placeholder{ color:#94a3b8; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1">Edit Akun Admin</h4>
    <small class="text-muted">Perbarui data admin dan role akses.</small>
  </div>

  <a href="{{ route('super.admin.personel.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    Periksa kembali input yang kamu isi.
  </div>
@endif

<div class="stat-card">
  <form action="{{ route('super.admin.personel.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>

    <input type="text"
       name="name"
       value="{{ old('name', $user->name) }}"
       class="form-control"
       @if($user->id === auth()->id()) readonly @endif>

    @if($user->id === auth()->id())
      <small class="text-muted d-block mt-1">
      Untuk mengganti nama akun Anda, gunakan menu <b>Profil</b> di kanan atas.
     </small>
    @endif
      </div>

      <div class="col-md-6">
        <label class="form-label">Pangkat</label>
        <input type="text" name="pangkat"
               value="{{ old('pangkat', $user->pangkat) }}"
               class="form-control @error('pangkat') is-invalid @enderror"
               placeholder="Contoh: AKP / AKBP / dst">
        @error('pangkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- ✅ NRP (WAJIB ANGKA) --}}
      <div class="mb-3">
        <label class="form-label">NRP</label>
        <input type="text"
           name="nrp"
           inputmode="numeric"
           pattern="[0-9]*"
           title="NRP wajib angka saja (tanpa huruf)."
           value="{{ old('nrp', $user->nrp) }}"
           class="form-control @error('nrp') is-invalid @enderror"
           placeholder="Masukkan NRP (angka saja)">
        <small class="text-muted d-block mt-1">
          NRP wajib angka saja, tidak boleh huruf. Contoh: 12345678.
        </small>
        @error('nrp') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email"
               value="{{ old('email', $user->email) }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label class="form-label">Role</label>
        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
          <option value="admin" {{ old('role', $user->role)==='admin' ? 'selected' : '' }}>Admin</option>
          <option value="super_admin" {{ old('role', $user->role)==='super_admin' ? 'selected' : '' }}>Super Admin</option>
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label class="form-label">Password Baru (Opsional)</label>
        <div class="input-group">
          <input type="password" name="password" id="editPassword"
                 class="form-control @error('password') is-invalid @enderror"
                 placeholder="Kosongkan jika tidak diganti">
          <button class="btn btn-outline-secondary" type="button" onclick="togglePass('editPassword', this)">
            <i class="bi bi-eye"></i>
          </button>
        </div>
        @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label class="form-label">Konfirmasi Password Baru</label>
        <div class="input-group">
          <input type="password" name="password_confirmation" id="editPassword2"
                 class="form-control"
                 placeholder="Ulangi password baru">
          <button class="btn btn-outline-secondary" type="button" onclick="togglePass('editPassword2', this)">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <a href="{{ route('super.admin.personel.index') }}" class="btn btn-light">Batal</a>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2-circle"></i> Simpan Perubahan
      </button>
    </div>
  </form>
</div>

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
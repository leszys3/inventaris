@php
  $isSuper = auth()->user()->role === 'super_admin';
  $layout  = $isSuper ? 'super_admin.layout' : 'admin.layout';
@endphp

@extends($layout)

@section('title','Profil')
@section('topbar_tittle', $isSuper ? 'Profil - Super Admin' : 'Profil - Admin')

@section('content')

@php
  $backUrl = $isSuper ? route('super.admin.dashboard') : route('admin.dashboard');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1">Profil Saya</h4>
    <small class="text-muted">Ubah nama, email, dan password dari sini.</small>
  </div>

  <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

{{-- ALERT --}}
@if(session('status'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('status') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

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

<div class="row g-4">

  {{-- ====== UPDATE PROFIL ====== --}}
  <div class="col-lg-6">
    <div class="stat-card">
      <h6 class="fw-bold mb-3">Informasi Profil</h6>

      <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text"
                 name="name"
                 value="{{ old('name', auth()->user()->name) }}"
                 class="form-control @error('name') is-invalid @enderror"
                 required>
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email"
                 name="email"
                 value="{{ old('email', auth()->user()->email) }}"
                 class="form-control @error('email') is-invalid @enderror"
                 required>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Pangkat</label>
          <input type="text"
                 name="pangkat"
                 value="{{ old('pangkat', auth()->user()->pangkat) }}"
                 class="form-control @error('pangkat') is-invalid @enderror"
                 placeholder="Contoh: AKP / AKBP / dst">
          @error('pangkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">NRP</label>
          <input type="text"
                 name="nrp"
                 value="{{ old('nrp', auth()->user()->nrp) }}"
                 class="form-control @error('nrp') is-invalid @enderror"
                 placeholder="Nomor Registrasi Pokok">
          @error('nrp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">
          <i class="bi bi-save"></i> Simpan Profil
        </button>
      </form>
    </div>
  </div>

  {{-- ====== UPDATE PASSWORD ====== --}}
  <div class="col-lg-6">
    <div class="stat-card">
      <h6 class="fw-bold mb-3">Ubah Password</h6>

      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Password Saat Ini</label>
          <div class="input-group">
            <input type="password"
                   name="current_password"
                   id="curPass"
                   class="form-control @error('current_password') is-invalid @enderror"
                   required>
            <button class="btn btn-outline-secondary" type="button" onclick="toggleEye('curPass', this)">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          @error('current_password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Password Baru</label>
          <div class="input-group">
            <input type="password"
                   name="password"
                   id="newPass"
                   class="form-control @error('password') is-invalid @enderror"
                   required>
            <button class="btn btn-outline-secondary" type="button" onclick="toggleEye('newPass', this)">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Konfirmasi Password Baru</label>
          <div class="input-group">
            <input type="password"
                   name="password_confirmation"
                   id="newPass2"
                   class="form-control"
                   required>
            <button class="btn btn-outline-secondary" type="button" onclick="toggleEye('newPass2', this)">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button class="btn btn-warning">
          <i class="bi bi-shield-lock"></i> Update Password
        </button>
      </form>
    </div>
  </div>

</div>

<script>
function toggleEye(id, btn){
  const input = document.getElementById(id);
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
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Inventaris Divtik Bagjiansis</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --biru-utama:#0B2C52;
  --biru-gelap:#071A33;
  --error:#dc3545;
}

*{ box-sizing:border-box; }

/* ✅ Tambahan: pastikan pseudo-element ikut body dan tidak ganggu klik */
body{
  position:relative;
}
body::before,
body::after{
  pointer-events:none;
}

/* ✅ Tambahan: grid pattern halus (instansi vibes) */
body .bg-grid{
  position:fixed;
  inset:0;
  z-index:0;
  pointer-events:none;
  background-image:
    linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px);
  background-size: 42px 42px;
  opacity:.6;
}

/* ✅ Tambahan: vignette halus biar lebih “resmi” */
body .bg-vignette{
  position:fixed;
  inset:0;
  z-index:0;
  pointer-events:none;
  background: radial-gradient(circle at center, rgba(0,0,0,0) 40%, rgba(0,0,0,0.25) 100%);
}

body::before{
  content:"";
  position:absolute;
  width:600px;
  height:600px;
  background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
  top:-200px;
  left:-200px;
  animation: floatLight 8s ease-in-out infinite alternate;
}

body::after{
  content:"";
  position:absolute;
  width:500px;
  height:500px;
  background: radial-gradient(circle, rgba(255,255,255,0.06), transparent 70%);
  bottom:-200px;
  right:-200px;
  animation: floatLight 10s ease-in-out infinite alternate-reverse;
}

@keyframes floatLight{
  from{ transform: translateY(0px); }
  to{ transform: translateY(40px); }
}

body{
  margin:0;
  height:100vh;
  padding:16px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-family:"Segoe UI",sans-serif;
  background: linear-gradient(-45deg, #071A33, #0B2C52, #123B6E, #071A33);
  background-size: 400% 400%;
  animation: gradientMove 15s ease infinite;
  overflow:hidden;
}

/* CARD (✅ dibikin lebih kecil + anti kepotong) */
.login-card{
  background:white;
  padding:28px 24px;             /* ✅ lebih kecil */
  border-radius:26px;            /* ✅ bulet makin keliatan */
  width:100%;
  max-width:340px;               /* ✅ lebih kecil */
  box-shadow:0 30px 70px rgba(0,0,0,.35);
  text-align:center;
  animation:fadeUp .6s ease forwards;
  position:relative;
  z-index:2;
  animation: cardFade 1s ease forwards;

  max-height:calc(100vh - 48px); /* ✅ biar ga kepotong */
  overflow:auto;                 /* ✅ kalau layar pendek/zoom besar */

  backdrop-filter: blur(15px);
  background: rgba(255,255,255,0.9);
  border: 1px solid rgba(255,255,255,0.3);
}

/* ✅ Tambahan: scroll halus & rapi kalau terpaksa overflow */
.login-card::-webkit-scrollbar{ width:8px; }
.login-card::-webkit-scrollbar-thumb{
  background: rgba(11,44,82,.25);
  border-radius:999px;
}
.login-card::-webkit-scrollbar-track{
  background: rgba(0,0,0,0.04);
  border-radius:999px;
}

/* ✅ Tambahan: header mini instansi (teks kecil) */
.login-badge{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:6px 10px;
  border-radius:999px;
  font-size:11px;
  font-weight:700;
  letter-spacing:.4px;
  color:rgba(11,44,82,.92);
  background: rgba(11,44,82,.08);
  border: 1px solid rgba(11,44,82,.12);
  margin: 0 auto 10px;
}

/* LOGO */
.login-logo{ width:72px; margin-bottom:12px; }

/* TITLE */
.login-main{
  font-weight:800;
  font-size:20px;
  letter-spacing:3px;
  color:var(--biru-utama);
}
.login-system{
  font-weight:700;
  font-size:15px;
  text-transform:uppercase;
  margin-bottom:14px;
}
.divider{
  height:3px;
  width:50px;
  background:var(--biru-utama);
  margin:12px auto 18px auto;    /* ✅ rapetin dikit biar card lebih pendek */
  border-radius:10px;
}

/* INPUT */
.form-control{
  border-radius:50px;
  padding:13px 55px 13px 20px;
  border:1px solid #ddd;
  font-size:14px;
  transition: all .3s ease;
}
.form-control:focus{
  border-color:var(--biru-utama);
  box-shadow:0 0 0 3px rgba(11,44,82,.12);
  transform: scale(1.02);
}
.form-control.is-invalid{
  border:2px solid var(--error) !important;
  border-radius:50px !important;
  box-shadow:none !important;
}

/* ✅ Tambahan: label sedikit lebih tegas (rapi instansi) */
.form-label{
  font-weight:700;
  color:#334155;
  font-size:13px;
}

/* =========================
   PASSWORD WRAPPER FIX (STABIL)
========================= */
.password-wrapper{ position:relative; }

/* ✅ wrapper khusus input+icon (tingginya stabil, error ga ngaruh) */
.password-field{
  position:relative;
}

/* kasih ruang kanan untuk icon */
.password-field .form-control{
  padding-right:88px;
}

/* matiin icon invalid bawaan bootstrap biar ga ganggu */
.password-field .form-control.is-invalid{
  background-image:none !important;
  padding-right:88px !important;
}

/* ✅ ICON MATA NEMPEL KE INPUT, GA AKAN TURUN */
.password-field i{
  position:absolute;
  right:18px;
  top:50%;
  transform:translateY(-50%);
  cursor:pointer;
  color:#999;
  font-size:18px;
  z-index:10;
  line-height:1;
}

/* ✅ Tambahan: hover icon mata lebih jelas */
.password-field i:hover{
  color: rgba(11,44,82,.85);
}

/* ✅ ERROR DI BAWAH INPUT & DI KIRI */
.password-wrapper .invalid-feedback{
  display:block !important;
  margin-top:6px;
  padding-left:10px;
  text-align:left;
  color:var(--error);
  font-size:12px;
  line-height:1.2;
}

/* BUTTON */
.btn-login{
  background:var(--biru-utama);
  color:#fff;
  border:none;
  padding:12px;                  /* ✅ rapetin dikit */
  border-radius:50px;
  font-weight:600;
  width:100%;
  transition: all .3s ease;
}
.btn-login:hover{
  background:var(--biru-gelap);
  transform:translateY(-2px);
  box-shadow:0 10px 25px rgba(0,0,0,.25);
  letter-spacing: 0.5px;
}

/* ✅ Tambahan: state loading (anti double click) */
.btn-login.loading{
  pointer-events:none;
  opacity:.85;
  position:relative;
}
.btn-login.loading::after{
  content:"";
  width:16px;
  height:16px;
  border-radius:50%;
  border:2px solid rgba(255,255,255,.55);
  border-top-color:#fff;
  display:inline-block;
  margin-left:10px;
  vertical-align:middle;
  animation: spin .8s linear infinite;
}
@keyframes spin{ to{ transform: rotate(360deg); } }

/* BACK BUTTON */
.btn-back{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  width:100%;
  margin-top:10px;
  padding:11px;                  /* ✅ rapetin dikit */
  border-radius:50px;
  border:1px solid rgba(11,44,82,.25);
  background:transparent;
  color:var(--biru-utama);
  font-weight:600;
  text-decoration:none;
  transition:.3s;
}
.btn-back:hover{
  background:rgba(11,44,82,.07);
  transform:translateY(-1px);
}

.login-note{
  font-size:12px;
  color:#888;
  margin-top:14px;               /* ✅ rapetin */
}

@keyframes fadeUp{
  from{opacity:0;transform:translateY(20px);}
  to{opacity:1;transform:translateY(0);}
}

/* ✅ ekstra aman kalau tinggi layar kecil / zoom besar */
@media (max-height: 700px){
  body{ padding:18px; }
  .login-card{ max-width:330px; padding:24px 20px; border-radius:24px; }
  .login-logo{ width:64px; margin-bottom:12px; }
}

@keyframes gradientMove {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
@keyframes cardFade{
  from{
    opacity:0;
    transform: translateY(30px) scale(0.98);
  }
  to{
    opacity:1;
    transform: translateY(0) scale(1);
  }
}
</style>
</head>

<body>

<!-- ✅ Tambahan: background grid & vignette (aman, ga ganggu struktur form) -->
<div class="bg-grid"></div>
<div class="bg-vignette"></div>

<div class="login-card">

  

  <img src="{{ asset('images/logo-divtik.png') }}" class="login-logo">

  <div class="login-main">LOGIN</div>
  <div class="login-system">
    SISTEM INVENTARIS<br>DIVTIK BAGJIANSIS
  </div>

  <div class="divider"></div>

  <form method="POST" action="{{ route('login') }}" id="loginForm">
  @csrf

  <div class="mb-3 text-start">
    <label class="form-label">Email</label>
    <input type="email"
           name="email"
           value="{{ old('email') }}"
           class="form-control @error('email') is-invalid @enderror"
           required
           @if($errors->has('email') || (!$errors->any() && !$errors->has('password'))) autofocus @endif>

    @error('email')
    <div class="invalid-feedback d-block">
      {{ $message }}
    </div>
    @enderror
  </div>

  <div class="mb-3 text-start password-wrapper">
    <label class="form-label">Password</label>

    <!-- ✅ INI YANG BIKIN FIX -->
    <div class="password-field">
      <input type="password"
             name="password"
             id="password"
             class="form-control @error('password') is-invalid @enderror"
             required
             @if($errors->has('password')) autofocus @endif>

      <i class="bi bi-eye-slash" id="togglePassword"></i>
    </div>

    @error('password')
    <div class="invalid-feedback d-block">
      {{ $message }}
    </div>
    @enderror
  </div>

  <button type="submit" class="btn-login mt-3" id="btnLogin">
    Masuk ke Sistem
  </button>

  <a href="{{ route('home') }}" class="btn-back">
    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
  </a>

  </form>

  <div class="login-note">
    Sistem Internal – Akses Terbatas
  </div>

</div>

<script>
const toggle = document.getElementById("togglePassword");
const password = document.getElementById("password");

toggle.addEventListener("click", function () {
  const type = password.getAttribute("type") === "password" ? "text" : "password";
  password.setAttribute("type", type);
  this.classList.toggle("bi-eye");
  this.classList.toggle("bi-eye-slash");
});

/* ✅ Tambahan: anti double submit + loading halus */
const form = document.getElementById('loginForm');
const btn  = document.getElementById('btnLogin');
form.addEventListener('submit', function(){
  btn.classList.add('loading');
});
</script>

</body>
</html>
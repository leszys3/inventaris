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

body{
margin:0;
height:100vh;
display:flex;
align-items:center;
justify-content:center;
background:linear-gradient(135deg,#071A33,#0B2C52);
font-family:"Segoe UI",sans-serif;
}

/* CARD */
.login-card{
background:white;
padding:55px 50px;
border-radius:20px;
width:100%;
max-width:430px;
box-shadow:0 30px 70px rgba(0,0,0,.35);
text-align:center;
animation:fadeUp .6s ease forwards;
}

/* ✅ FIX: kalau layar pendek, biar tidak perlu scroll dan tombol login keliatan full */
@media (max-height: 740px){
  .login-card{ padding:40px 40px; }
  .login-logo{ width:72px; margin-bottom:18px; }
  .divider{ margin:14px auto 22px auto; }
  .login-note{ margin-top:18px; }
}
@media (max-height: 660px){
  .login-card{ padding:32px 32px; border-radius:18px; }
  .login-logo{ width:64px; margin-bottom:14px; }
  .login-main{ font-size:18px; }
  .login-system{ font-size:14px; margin-bottom:12px; }
  .divider{ margin:12px auto 18px auto; }
  .btn-login{ padding:12px; }
}

/* LOGO */
.login-logo{
width:85px;
margin-bottom:25px;
}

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
margin-bottom:18px;
}

/* Divider */
.divider{
height:3px;
width:50px;
background:var(--biru-utama);
margin:18px auto 30px auto;
border-radius:10px;
}

/* INPUT */
.form-control{
border-radius:50px; /* 🔥 tetap bulat */
padding:13px 20px;
border:1px solid #ddd;
font-size:14px;
transition:.3s;
}

.form-control:focus{
border-color:var(--biru-utama);
box-shadow:0 0 0 3px rgba(11,44,82,.12);
}

/* 🔥 FIX ERROR STYLE */
.form-control.is-invalid{
border:2px solid var(--error) !important;
border-radius:50px !important; /* tetap bulat */
box-shadow:none !important;
}

.invalid-feedback{
font-size:12px;
text-align:left;
margin-top:6px;
padding-left:10px;
}

/* PASSWORD ICON */
.password-wrapper{
position:relative;
}

.password-wrapper i{
position:absolute;
right:20px;
/* ✅ FIX UTAMA: geser biar pas di tengah input (bukan tengah label+input) */
top:calc(50% + 14px);
transform:translateY(-50%);
cursor:pointer;
color:#999;
line-height:1;
padding:4px;
}

/* BUTTON */
.btn-login{
background:var(--biru-utama);
color:#fff;
border:none;
padding:14px;
border-radius:50px;
font-weight:600;
width:100%;
transition:.3s;
}

.btn-login:hover{
background:var(--biru-gelap);
transform:translateY(-2px);
box-shadow:0 15px 30px rgba(0,0,0,.25);
}

/* ✅ Tombol Kembali (baru) */
.btn-back{
display:flex;
align-items:center;
justify-content:center;
gap:8px;
width:100%;
margin-top:10px;
padding:12px;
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
margin-top:25px;
}

@keyframes fadeUp{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}

</style>
</head>

<body>

<div class="login-card">

<img src="{{ asset('images/logo-divtik.png') }}" class="login-logo">

<div class="login-main">LOGIN</div>
<div class="login-system">
SISTEM INVENTARIS<br>DIVTIK BAGJIANSIS
</div>

<div class="divider"></div>

<form method="POST" action="{{ route('login') }}">
@csrf

<div class="mb-3 text-start">
<label class="form-label">Email</label>
<input type="email"
       name="email"
       value="{{ old('email') }}"
       class="form-control @error('email') is-invalid @enderror"
       required autofocus>

@error('email')
<div class="invalid-feedback d-block">
{{ $message }}
</div>
@enderror
</div>

<div class="mb-3 text-start password-wrapper">
<label class="form-label">Password</label>
<input type="password"
       name="password"
       id="password"
       class="form-control @error('password') is-invalid @enderror"
       required>

<i class="bi bi-eye-slash" id="togglePassword"></i>

@error('password')
<div class="invalid-feedback d-block">
{{ $message }}
</div>
@enderror
</div>

<button type="submit" class="btn-login mt-3">
Masuk ke Sistem
</button>

<!-- ✅ Tambahan tombol kembali -->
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
</script>

</body>
</html>
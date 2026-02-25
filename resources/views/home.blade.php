<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DIVTIK BAGJIANSIS - Sistem Inventaris Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

:root{
--biru-utama:#0B2C52;
--biru-gelap:#071A33;
--abu:#f4f6f9;
}

body{
font-family:"Segoe UI", Arial, sans-serif;
margin:0;
background:var(--abu);
padding-top:80px;
overflow-x:hidden;
}

/* ================= TOPBAR (FIX: lebih rapi & instansi) ================= */
.topbar{
background:rgba(7,26,51,.98);
color:white;
font-size:12.5px;
padding:8px 0;
}

.topbar-inner{
display:flex;
align-items:center;
justify-content:center;   /* ✅ jadi rapi di tengah */
gap:16px;
flex-wrap:wrap;           /* ✅ kalau layar kecil, turun ke bawah dengan rapi */
line-height:1.2;
}

.topbar-item{
display:inline-flex;
align-items:center;
gap:8px;
color:rgba(255,255,255,.92);
text-decoration:none;
white-space:nowrap;

/* ✅ FIX: biar icon & teks rata banget */
line-height:1;
}

.topbar-item i{
/* ✅ FIX: bikin box icon sama semua, jadi terlihat sejajar */
width:18px;
height:18px;
display:inline-flex;
align-items:center;
justify-content:center;
font-size:14px;
line-height:1;

/* ✅ FIX: sedikit nudge biar rata dengan teks */
position:relative;
top:0.5px;

opacity:.9;
}

.topbar-dot{
width:5px;
height:5px;
border-radius:50%;
background:rgba(255,255,255,.35);

/* ✅ FIX: dot selalu center vertikal */
align-self:center;
}

@media (max-width: 576px){
  .topbar{font-size:12px;}
  .topbar-inner{gap:10px;}
}

/* ================= PREMIUM NAVBAR ================= */
.navbar{
background:rgba(11,44,82,.85);
backdrop-filter:blur(10px);
transition:all .3s ease;
padding:18px 0;
}

.navbar.scrolled{
padding:10px 0;
background:rgba(11,44,82,.95);
box-shadow:0 8px 25px rgba(0,0,0,.2);
}

.navbar-brand{
display:flex;
align-items:center;
gap:10px;
color:white !important;
font-weight:600;
}

.navbar-brand img{
height:42px;
transition:.3s;
}

.navbar.scrolled .navbar-brand img{
height:36px;
}

/* ========= BRAND TEXT (DIVTIK / BAGJIANSIS 2 BARIS) ========= */
.brand-text{
display:flex;
flex-direction:column;
line-height:1.05;
}

.brand-top{
font-size:14px;
font-weight:800;
letter-spacing:1px;
}

.brand-bottom{
font-size:12px;
font-weight:700;
letter-spacing:1px;
opacity:0.95;
}
/* =========================================================== */

/* LOGIN BUTTON (lebih formal/instansi) */
.btn-admin{
background:transparent;
color:#ffffff !important;
border:1px solid rgba(255,255,255,.65);
border-radius:999px;
padding:8px 18px;
font-size:12.5px;
font-weight:700;
letter-spacing:.4px;
display:inline-flex;
align-items:center;
gap:8px;
transition:background .25s ease, color .25s ease, border-color .25s ease, box-shadow .25s ease;
}

.btn-admin:hover{
background:#ffffff;
color:#0B2C52 !important;
border-color:#ffffff;
box-shadow:0 10px 25px rgba(0,0,0,.18);
}

.btn-admin:focus{
outline:none;
box-shadow:0 0 0 .2rem rgba(255,255,255,.25);
}

.navbar.scrolled .btn-admin{
padding:7px 16px;
font-size:12px;
}

/* ================= HERO ================= */
.hero{
position:relative;
background:linear-gradient(135deg,#0a2442,#0f355d);
color:white;
padding:160px 0;
text-align:center;
overflow:hidden;
}

.hero::before{
content:"";
position:absolute;
top:50%;
left:50%;
transform:translate(-50%,-50%);
width:420px;
height:420px;
background:url('{{ asset('images/logo-divtik.png') }}') no-repeat center;
background-size:contain;
opacity:0.04;
}

.fade-up{
opacity:0;
transform:translateY(30px);
transition:all .8s ease;
}

.fade-up.show{
opacity:1;
transform:translateY(0);
}

.hero h1{
font-size:34px;
font-weight:600;
}

.hero p{
max-width:650px;
margin:20px auto 35px auto;
font-size:14px;
color:rgba(255,255,255,.85);
}

/* PUBLIC BUTTON */
.btn-bulat{
padding:11px 24px;
border-radius:50px;
font-weight:500;
font-size:13px;
transition:all .3s ease;
display:inline-flex;
align-items:center;
gap:8px;
}

.btn-soft{
border:1px solid rgba(255,255,255,.6);
color:white !important;
background:transparent;
}

.btn-soft:hover{
background:white;
color:#0B2C52 !important;
transform:translateY(-3px);
box-shadow:0 10px 25px rgba(0,0,0,.2);
}

/* ================= GLASS CARD ================= */
.section{
padding:90px 0;
background:white;
}

.feature-card{
border-radius:20px;
padding:35px;
transition:all .4s ease;
background:rgba(255,255,255,.55);
backdrop-filter:blur(12px);
border:1px solid rgba(255,255,255,.4);
box-shadow:0 8px 20px rgba(0,0,0,.05);
opacity:0;
transform:translateY(40px);
}

.feature-card.show{
opacity:1;
transform:translateY(0);
}

.feature-card:hover{
transform:translateY(-6px);
box-shadow:0 20px 40px rgba(0,0,0,.12);
}

.feature-icon{
width:60px;
height:60px;
border-radius:50%;
background:rgba(11,44,82,.08);
display:flex;
align-items:center;
justify-content:center;
margin:0 auto 18px auto;
color:var(--biru-utama);
font-size:22px;
transition:.3s;
}

.feature-card:hover .feature-icon{
background:rgba(11,44,82,.15);
}

/* ================= STAT PREMIUM ================= */
.stat-section{
background:var(--biru-utama);
color:white;
padding:80px 0;
text-align:center;
}

.stat-box{
transition:.3s ease;
}

.stat-box:hover{
transform:translateY(-5px);
}

.stat-number{
font-size:32px;
font-weight:600;
}

/* FOOTER */
footer{
background:#111;
color:#bbb;
padding:35px 0;
text-align:center;
font-size:13px;
}

</style>
</head>

<body>

<div class="topbar">
  <div class="container">
    <div class="topbar-inner">
      <span class="topbar-item">
        <i class="bi bi-geo-alt"></i>
        Jl. Trunojoyo No. 3, Kebayoran Baru, Jakarta Selatan 
      </span>

      <span class="topbar-dot"></span>

      <a class="topbar-item" href="mailto:  bagjiansis@divtik.com
">
        <i class="bi bi-envelope"></i>
        bagjiansis@divtik.com
      </a>

      <span class="topbar-dot"></span>

      <a class="topbar-item" href="tel:+622155501234">
        <i class="bi bi-telephone"></i>
        (021) 5550-1234
      </a>
    </div>
  </div>
</div>

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">

<a class="navbar-brand" href="{{ route('home') }}">
  <img src="{{ asset('images/logo-divtik.png') }}">

  <span class="brand-text">
    <span class="brand-top">DIVTIK</span>
    <span class="brand-bottom">BAGJIANSIS</span>
  </span>
</a>

<div class="ms-auto">
<a href="{{ route('login') }}" class="btn-admin">
  <i class="bi bi-shield-lock"></i>
  Login Admin
</a>
</div>

</div>
</nav>

<section class="hero">
<div class="container">

<h1 class="fade-up">SISTEM INVENTARIS BARANG<br>DIVTIK BAGJIANSIS</h1>

<p class="fade-up">
Platform pengelolaan inventaris instansi berbasis digital yang transparan,
terstruktur, dan profesional.
</p>

<div class="d-flex flex-wrap justify-content-center gap-3 fade-up">

<a href="{{ route('barang.public') }}" class="btn btn-bulat btn-soft">
<i class="bi bi-box-seam"></i>
Lihat Barang
</a>

<a href="{{ route('permohonan.create') }}" class="btn btn-bulat btn-soft">
<i class="bi bi-pencil-square"></i>
Ajukan Permohonan
</a>

<a href="{{ route('permohonan.cek') }}" class="btn btn-bulat btn-soft">
<i class="bi bi-search"></i>
Cek Status
</a>

</div>

</div>
</section>

<section class="section" style="background:#f9fbfd;">
<div class="container text-center">

<h4 class="mb-5 fw-semibold">Keunggulan Sistem</h4>

<div class="row">

<div class="col-md-4 mb-4">
<div class="feature-card">
<div class="feature-icon">
<i class="bi bi-shield-check"></i>
</div>
<h6>Keamanan Data</h6>
<p class="text-muted small">
Akses berbasis role dan sistem terpusat yang aman.
</p>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="feature-card">
<div class="feature-icon">
<i class="bi bi-bar-chart-line"></i>
</div>
<h6>Monitoring Real-Time</h6>
<p class="text-muted small">
Pantau kondisi barang secara langsung dan akurat.
</p>
</div>
</div>

<div class="col-md-4 mb-4">
<div class="feature-card">
<div class="feature-icon">
<i class="bi bi-clock-history"></i>
</div>
<h6>Audit & Transparansi</h6>
<p class="text-muted small">
Seluruh aktivitas tercatat untuk akuntabilitas.
</p>
</div>
</div>

</div>
</div>
</section>

<section class="stat-section">
<div class="container">
<div class="row">

<div class="col-md-3 stat-box">
<h2 class="stat-number" data-target="90">0</h2>
<p>Total Barang</p>
</div>

<div class="col-md-3 stat-box">
<h2 class="stat-number" data-target="24">0</h2>
<p>Personil</p>
</div>

<div class="col-md-3 stat-box">
<h2 class="stat-number" data-target="5">0</h2>
<p>Kategori</p>
</div>

<div class="col-md-3 stat-box">
<h2 class="stat-number" data-target="100">0</h2>
<p>Transparansi (%)</p>
</div>

</div>
</div>
</section>

<footer>
©️ 2026 DIVTIK BAGJIANSIS — Sistem Inventaris Barang
</footer>

<script>

/* NAVBAR SCROLL EFFECT */
window.addEventListener("scroll", function(){
document.querySelector(".navbar").classList.toggle("scrolled", window.scrollY > 50);
});

/* FADE UP */
window.addEventListener("load", function(){
document.querySelectorAll('.fade-up').forEach(el=>{
el.classList.add('show');
});
});

/* INTERSECTION OBSERVER */
const observer = new IntersectionObserver(entries=>{
entries.forEach(entry=>{
if(entry.isIntersecting){
entry.target.classList.add('show');
}
});
},{threshold:0.2});

document.querySelectorAll('.feature-card').forEach(card=>{
observer.observe(card);
});

/* COUNT UP ANIMATION */
const counters = document.querySelectorAll('.stat-number');
counters.forEach(counter=>{
const updateCount = () => {
const target = +counter.getAttribute('data-target');
const count = +counter.innerText;
const increment = target / 100;

if(count < target){
counter.innerText = Math.ceil(count + increment);
setTimeout(updateCount, 15);
}else{
counter.innerText = target;
}
};
updateCount();
});

</script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title') - Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
--biru-utama:#0B2C52;
--biru-gelap:#071A33;
--dark-bg:#0f172a;
--dark-card:#1e293b;
--dark-text:#f8fafc;
--dark-muted:#cbd5e1;

--dark-success:#4ade80;
--dark-warning:#facc15;
--dark-danger:#f87171;
--dark-primary:#60a5fa;
}

body{
margin:0;
font-family:"Segoe UI",sans-serif;
background:linear-gradient(135deg,#eef2f7,#f8fafc);
color:#1e293b;
transition:.3s;
}

body.dark{
background:linear-gradient(135deg,#0f172a,#1e293b);
color:var(--dark-text);
}

/* ================= SIDEBAR ================= */

.sidebar{
position:fixed;
width:250px;
height:100vh;
background:linear-gradient(180deg,var(--biru-utama),var(--biru-gelap));
padding:25px 20px;
color:white;
box-shadow:5px 0 25px rgba(0,0,0,.15);
display:flex;
flex-direction:column;
z-index:100;
}

.logo-box{
text-align:center;
margin-bottom:30px;
}

.logo-box img{
width:55px;
margin-bottom:8px;
}

.logo-box .brand-top{
font-size:14px;
letter-spacing:1px;
margin:0;
font-weight:800;
line-height:1.1;
}

.logo-box .brand-bottom{
font-size:12px;
letter-spacing:1px;
margin:3px 0 0 0;
font-weight:700;
opacity:.95;
line-height:1.1;
}

.sidebar a{
display:flex;
align-items:center;
gap:10px;
padding:11px 14px;
border-radius:12px;
color:white;
text-decoration:none;
font-size:14px;
margin-bottom:8px;
transition:.3s;
}

.sidebar a:hover{
background:rgba(255,255,255,.15);
transform:translateX(5px);
}

/* ================= TOPBAR ================= */

.topbar{
margin-left:250px;
height:70px;
background:rgba(255,255,255,0.85);
backdrop-filter:blur(8px);
display:flex;
align-items:center;
justify-content:flex-end;
padding:0 30px;
box-shadow:0 5px 20px rgba(0,0,0,.05);
transition:.3s;
position:relative;
z-index:1000;
}

body.dark .topbar{
background:rgba(30,41,59,.95);
}

/* === Judul topbar (tengah) === */
.topbar-title{
position:absolute;
left:50%;
transform:translateX(-50%);
font-weight:800;
letter-spacing:1px;
font-size:18px;
color:#0b2c52;
display:flex;
align-items:center;
gap:10px;
user-select:none;
white-space:nowrap;
max-width:70%;
overflow:hidden;
text-overflow:ellipsis;
pointer-events:none;
}

body.dark .topbar-title{
color:#f8fafc;
}

@media (max-width: 768px){
  .topbar-title{font-size:14px;max-width:55%;}
}

/* ================= PROFILE ================= */

.profile-box{
position:relative;
cursor:pointer;
font-weight:600;
display:flex;
align-items:center;
gap:10px;
margin-left:auto;
}

.profile-meta{
display:flex;
flex-direction:column;
line-height:1.05;
}

.profile-name{
font-weight:700;
}

.profile-role{
font-size:12px;
opacity:.85;
}

body.dark .profile-role{ color:#cbd5e1; }

.profile-dropdown{
position:absolute;
right:0;
top:55px;
background:white;
border-radius:12px;
box-shadow:0 15px 40px rgba(0,0,0,.25);
width:200px;
display:none;
overflow:hidden;
z-index:5000;
}

body.dark .profile-dropdown{
background:#1e293b;
}

.profile-dropdown a,
.profile-dropdown button{
border:none;
background:none;
width:100%;
text-align:left;
padding:12px 15px;
font-size:13px;
color:#333;
display:flex;
align-items:center;
gap:10px;
text-decoration:none;
}

body.dark .profile-dropdown a,
body.dark .profile-dropdown button{
color:#fff;
}

.profile-dropdown a:hover,
.profile-dropdown button:hover{
background:#f2f2f2;
}

body.dark .profile-dropdown a:hover,
body.dark .profile-dropdown button:hover{
background:#334155;
}

/* garis pemisah dropdown */
.dropdown-divider{
height:1px;
background:rgba(0,0,0,.08);
margin:0;
}

body.dark .dropdown-divider{
background:rgba(255,255,255,.08);
}

/* ================= CONTENT ================= */

.content{
margin-left:250px;
padding:30px;
min-height:100vh;
position:relative;
z-index:1;
}

.dashboard-wrapper{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(15px);
border-radius:20px;
padding:30px;
box-shadow:0 20px 50px rgba(0,0,0,.05);
position:relative;
z-index:1;
}

body.dark .dashboard-wrapper{
background:rgba(30,41,59,0.95);
box-shadow:0 25px 60px rgba(0,0,0,.7);
}

/* ================= SECTION TITLE FIX ================= */

.dashboard-wrapper h1,
.dashboard-wrapper h2,
.dashboard-wrapper h3,
.dashboard-wrapper h4,
.dashboard-wrapper h5,
.dashboard-wrapper h6{
font-weight:700;
}

body.dark .dashboard-wrapper h1,
body.dark .dashboard-wrapper h2,
body.dark .dashboard-wrapper h3,
body.dark .dashboard-wrapper h4,
body.dark .dashboard-wrapper h5,
body.dark .dashboard-wrapper h6{
color:#ffffff !important;
}

body.dark .dashboard-wrapper .text-muted{
color:#cbd5e1 !important;
}

/* ================= STAT CARD (biar komponen aman di dark mode) ================= */
.stat-card{
background:#ffffff;
border-radius:18px;
padding:20px;
border:1px solid rgba(0,0,0,.06);
box-shadow:0 10px 25px rgba(0,0,0,.05);
}

body.dark .stat-card{
background:var(--dark-card);
border:1px solid rgba(255,255,255,.08);
box-shadow:0 18px 40px rgba(0,0,0,.55);
color:var(--dark-text);
}

/* ================= BADGE FIX FINAL ================= */

.badge{
padding:6px 10px;
border-radius:8px;
font-size:12px;
font-weight:600;
}

body.dark .badge.bg-success{background:#4ade80 !important;color:#000 !important;}
body.dark .badge.bg-warning{background:#facc15 !important;color:#000 !important;}
body.dark .badge.bg-danger{background:#f87171 !important;color:#000 !important;}
body.dark .badge.bg-primary{background:#60a5fa !important;color:#000 !important;}

/* Buttons outline dark-mode */
body.dark .btn-outline-primary{color:#60a5fa !important;border-color:#60a5fa !important;}
body.dark .btn-outline-success{color:#4ade80 !important;border-color:#4ade80 !important;}
body.dark .btn-outline-warning{color:#facc15 !important;border-color:#facc15 !important;}
body.dark .btn-outline-danger{color:#f87171 !important;border-color:#f87171 !important;}
body.dark .btn-outline-secondary{color:#e2e8f0 !important;border-color:#94a3b8 !important;}
body.dark .btn-outline-dark{color:#e2e8f0 !important;border-color:#94a3b8 !important;}

/* hover supaya tulisan gak ketutup kuning */
body.dark .btn-outline-warning:hover{
background:#facc15 !important;
color:#000 !important;
}

/* ================= FIX TABLE DARK MODE (biar Email/Role/Aksi KONTRAS) ================= */
body.dark .table{
color:#e2e8f0;
--bs-table-bg: transparent;
--bs-table-color: #e2e8f0;
}

body.dark .table thead th{
color:#f8fafc;
}

body.dark .table> :not(caption)>*>*{
background-color: transparent !important;
border-color: rgba(255,255,255,.10) !important;
}

/* ================= FIX MODAL (biar gak “layar gelap” doang) ================= */
.modal { z-index: 20000 !important; }
.modal-backdrop { z-index: 19999 !important; }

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

/* ================= QUICK ACTION Kelola Kategori (btn-outline-dark + badge tetap kontras) ================= */
body.dark .btn-outline-dark .badge,
body.dark .btn-outline-secondary .badge{
background:#facc15 !important;
color:#000 !important;
opacity:1 !important;
visibility:visible !important;
display:inline-block !important;
}

/* =========================
   ✅ TAMBAHAN FIX KONTRAS DASHBOARD ADMIN
   (tanpa ubah struktur lain)
========================= */

/* banyak dashboard admin pakai class "card card-dashboard" */
.card-dashboard{
border-radius:18px;
border:1px solid rgba(0,0,0,.06);
box-shadow:0 10px 25px rgba(0,0,0,.05);
background:#ffffff;
}

/* pastikan semua bootstrap card ikut gelap */
body.dark .card,
body.dark .card-dashboard{
background:var(--dark-card) !important;
border:1px solid rgba(255,255,255,.10) !important;
color:var(--dark-text) !important;
box-shadow:0 18px 40px rgba(0,0,0,.55) !important;
}

/* teks kecil dalam card biar kebaca */
body.dark .card .text-muted,
body.dark .card-dashboard .text-muted{
color:var(--dark-muted) !important;
}

/* tabel di dalam card biar tetap kontras */
body.dark .card .table{
color:#e2e8f0 !important;
}
body.dark .card .table thead th{
color:#f8fafc !important;
}
</style>
</head>
<body>

<div class="sidebar">
  <div class="logo-box">
    <img src="{{ asset('images/logo-divtik.png') }}">
    <div class="brand-top">DIVTIK</div>
    <div class="brand-bottom">BAGJIANSIS</div>
  </div>

  <a href="{{ route('admin.dashboard') }}">
    <i class="bi bi-grid-fill"></i> Dashboard
  </a>
  
  <a href="{{ route('admin.kategori.index') }}">
    <i class="bi bi-tags-fill"></i> Kategori Barang
 </a>

  <a href="{{ route('admin.barang.index') }}">
    <i class="bi bi-box-seam-fill"></i> Inventaris Barang
  </a>

  <a href="{{ route('admin.permohonan.index') }}">
    <i class="bi bi-clipboard-check-fill"></i> Permohonan
  </a>

  <a href="{{ route('admin.activity.index') }}">
    <i class="bi bi-clock-history"></i> Activity Log
  </a>


</div>

<div class="topbar">
  <div class="topbar-title">Data Inventaris BAGJIANSIS</div>

  <div class="profile-box" id="profileBox" onclick="toggleProfile()">
    <i class="bi bi-person-circle fs-5"></i>

    <div class="profile-meta">
      <div class="profile-name">{{ auth()->user()->name }}</div>
      <div class="profile-role">Admin</div>
    </div>

    <div class="profile-dropdown" id="profileDropdown">
      <button type="button" id="themeToggleBtn" onclick="toggleTheme(event)">
        <i class="bi bi-moon-stars"></i>
        <span id="themeToggleText">Mode</span>
      </button>

      <div class="dropdown-divider"></div>

      <a href="{{ route('profile.edit') }}">
        <i class="bi bi-person-gear"></i> Profil
      </a>

      <div class="dropdown-divider"></div>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    </div>
  </div>
</div>

<div class="content">
  <div class="dashboard-wrapper">
    @yield('content')
  </div>
</div>

@stack('modals')

<!-- ✅ Bootstrap Bundle (WAJIB untuk modal agar bisa diklik) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('show.bs.modal', function (e) {
  const modal = e.target;
  if (modal && modal.classList.contains('modal') && modal.parentElement !== document.body) {
    document.body.appendChild(modal);
  }
});
</script>

<script>
function toggleProfile(){
  const dropdown = document.getElementById('profileDropdown');
  dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function(e){
  const box = document.getElementById('profileBox');
  const dd  = document.getElementById('profileDropdown');
  if(!box.contains(e.target)){
    dd.style.display = 'none';
  }
});

function applyTheme(theme){
  if(theme === 'dark'){
    document.body.classList.add('dark');
  }else{
    document.body.classList.remove('dark');
  }
  localStorage.setItem('theme', theme);
  updateThemeText();
}

function updateThemeText(){
  const isDark = document.body.classList.contains('dark');
  const txt = document.getElementById('themeToggleText');
  const icon = document.querySelector('#themeToggleBtn i');

  if(isDark){
    txt.textContent = 'Mode Gelap (Aktif)';
    icon.className = 'bi bi-moon-stars';
  }else{
    txt.textContent = 'Mode Terang (Aktif)';
    icon.className = 'bi bi-sun';
  }
}

function toggleTheme(ev){
  ev.stopPropagation();
  const isDark = document.body.classList.contains('dark');
  applyTheme(isDark ? 'light' : 'dark');
}

(function initTheme(){
  const saved = localStorage.getItem('theme') || 'light';
  applyTheme(saved);
})();
</script>

</body>
</html>
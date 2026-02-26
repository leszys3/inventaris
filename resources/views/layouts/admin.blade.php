<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title','Dashboard Admin') - DIVTIK</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --primary:#0B3C5D;
    --sidebar:#1e293b;
    --sidebar-dark:#0f172a;
    --light-bg:#f4f7fa;
    --dark-bg:#0f172a;
    --card:#ffffff;
    --card-dark:#111827;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:var(--light-bg);
    transition:0.3s;
}

body.dark{
    background:var(--dark-bg);
    color:white;
}

.sidebar{
    width:240px;
    min-height:100vh;
    background:var(--sidebar);
    position:fixed;
    padding:30px 0 20px 0;
}

body.dark .sidebar{
    background:var(--sidebar-dark);
}

.sidebar img{
    height:50px;
    display:block;
    margin:0 auto 12px;
}

.sidebar h6{
    text-align:center;
    color:white;
    margin-bottom:22px;
    font-weight:700;
    letter-spacing:.5px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:10px;
    margin:0 10px 8px 10px;
    transition:.25s;
}

.sidebar a:hover{
    background:#334155;
}

.sidebar .menu-title{
    color:rgba(255,255,255,.65);
    font-size:11px;
    letter-spacing:1px;
    margin:18px 18px 10px;
    text-transform:uppercase;
}

.content{
    margin-left:240px;
    padding:30px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    margin-bottom:20px;
}

.topbar-left{
    font-weight:700;
    letter-spacing:.3px;
}

.topbar-right{
    display:flex;
    align-items:center;
    gap:12px;
}

.mode-btn{
    background:none;
    border:none;
    font-size:22px;
    cursor:pointer;
    line-height:1;
}

.profile{
    position:relative;
    cursor:pointer;
    user-select:none;
}

.profile-btn{
    display:flex;
    align-items:center;
    gap:10px;
    padding:8px 12px;
    border-radius:12px;
    border:1px solid rgba(0,0,0,.08);
    background:rgba(255,255,255,.7);
}

body.dark .profile-btn{
    background:rgba(17,24,39,.7);
    border-color:rgba(255,255,255,.12);
    color:#fff;
}

.profile-name{
    font-weight:700;
    font-size:13px;
    line-height:1.1;
}

.profile-role{
    font-size:11px;
    opacity:.75;
    line-height:1.1;
}

.profile-dropdown{
    position:absolute;
    right:0;
    top:48px;
    width:180px;
    background:#fff;
    border-radius:12px;
    box-shadow:0 18px 40px rgba(0,0,0,.18);
    overflow:hidden;
    display:none;
    z-index:9999;
}

body.dark .profile-dropdown{
    background:#111827;
}

.profile-dropdown a,
.profile-dropdown button{
    width:100%;
    text-align:left;
    border:none;
    background:none;
    padding:12px 14px;
    font-size:13px;
    display:flex;
    align-items:center;
    gap:10px;
    text-decoration:none;
    color:#111;
}

body.dark .profile-dropdown a,
body.dark .profile-dropdown button{
    color:#fff;
}

.profile-dropdown a:hover,
.profile-dropdown button:hover{
    background:rgba(0,0,0,.06);
}

body.dark .profile-dropdown a:hover,
body.dark .profile-dropdown button:hover{
    background:rgba(255,255,255,.08);
}

.divider{
    height:1px;
    background:rgba(0,0,0,.08);
}

body.dark .divider{
    background:rgba(255,255,255,.10);
}

/* optional: card dashboard biar konsisten */
.card-dashboard{
    background:var(--card);
    border-radius:16px;
    border:1px solid rgba(0,0,0,.06);
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}
body.dark .card-dashboard{
    background:var(--card-dark);
    border:1px solid rgba(255,255,255,.10);
    box-shadow:0 14px 35px rgba(0,0,0,.55);
}
</style>
</head>

<body>

<div class="sidebar">
    <img src="{{ asset('logo-divtik-baru.png') }}">
    <h6>DIVTIK BAGJIANSIS</h6>

    <div class="menu-title">Menu Admin</div>

    <a href="{{ route('admin.dashboard') }}">
        <span>🏠</span> <span>Dashboard</span>
    </a>

    {{-- Barang: pakai route yang benar kalau ada --}}
    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.barang.index') ? route('admin.barang.index') : route('admin.dashboard') }}">
        <span>📦</span> <span>Inventaris Barang</span>
    </a>

    {{-- Permohonan: kalau belum ada route admin, fallback aman --}}
    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.permohonan.index') ? route('admin.permohonan.index') : route('admin.dashboard') }}">
        <span>📝</span> <span>Permohonan</span>
    </a>

    {{-- Activity Log: kalau belum ada route admin, fallback aman --}}
    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.activity.index') ? route('admin.activity.index') : route('admin.dashboard') }}">
        <span>🕒</span> <span>Activity Log</span>
    </a>

    <div class="menu-title">Lainnya</div>

    <a href="{{ route('home') }}">
        <span>🌐</span> <span>Website</span>
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button class="btn btn-danger btn-sm">
            Logout
        </button>
    </form>
</div>

<div class="content">

    <div class="topbar">
        <div class="topbar-left">
            @yield('page_title','Dashboard Admin')
        </div>

        <div class="topbar-right">
            <button onclick="toggleMode()" class="mode-btn" id="modeIcon">🌙</button>

            <div class="profile" id="profileBox">
                <div class="profile-btn" onclick="toggleProfile(event)">
                    <div>
                        <div class="profile-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="profile-role">Admin</div>
                    </div>
                    <div>▾</div>
                </div>

                <div class="profile-dropdown" id="profileDropdown">
                    <a href="{{ route('profile.edit') }}">
                        <span>👤</span> Profil
                    </a>
                    <div class="divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">
                            <span>🚪</span> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @yield('content')

</div>

<script>
function toggleMode(){
    document.body.classList.toggle('dark');
    let icon = document.getElementById('modeIcon');
    icon.innerHTML = document.body.classList.contains('dark') ? '☀️' : '🌙';

    // simpan pilihan mode biar keingat
    localStorage.setItem('admin_theme', document.body.classList.contains('dark') ? 'dark' : 'light');
}

(function initMode(){
    const saved = localStorage.getItem('admin_theme');
    if(saved === 'dark'){
        document.body.classList.add('dark');
        document.getElementById('modeIcon').innerHTML = '☀️';
    }
})();

function toggleProfile(ev){
    ev.stopPropagation();
    const dd = document.getElementById('profileDropdown');
    dd.style.display = (dd.style.display === 'block') ? 'none' : 'block';
}

document.addEventListener('click', function(e){
    const box = document.getElementById('profileBox');
    const dd  = document.getElementById('profileDropdown');
    if(!box.contains(e.target)){
        dd.style.display = 'none';
    }
});
</script>

</body>
</html>
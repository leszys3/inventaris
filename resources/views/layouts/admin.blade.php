<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - DIVTIK</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --primary:#0B3C5D;
    --sidebar:#1e293b;
    --sidebar-dark:#0f172a;
    --light-bg:#f4f7fa;
    --dark-bg:#0f172a;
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
    padding-top:30px;
}

body.dark .sidebar{
    background:var(--sidebar-dark);
}

.sidebar img{
    height:50px;
    display:block;
    margin:0 auto 15px;
}

.sidebar h6{
    text-align:center;
    color:white;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    padding:10px 20px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#334155;
}

.content{
    margin-left:240px;
    padding:30px;
}

.topbar{
    display:flex;
    justify-content:flex-end;
    align-items:center;
    margin-bottom:20px;
}

.mode-btn{
    background:none;
    border:none;
    font-size:22px;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="sidebar">
    <img src="{{ asset('logo-divtik-baru.png') }}">
    <h6>DIVTIK BAGJIANSIS</h6>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>

    <!-- 🔥 FIX DI SINI: admin.barang belum ada -->
    <a href="{{ route('admin.dashboard') }}">Barang</a>

    <a href="{{ route('home') }}">Website</a>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button class="btn btn-danger btn-sm">
            Logout
        </button>
    </form>
</div>

<div class="content">

    <div class="topbar">
        <button onclick="toggleMode()" class="mode-btn" id="modeIcon">🌙</button>
    </div>

    @yield('content')

</div>

<script>
function toggleMode(){
    document.body.classList.toggle('dark');

    let icon = document.getElementById('modeIcon');

    if(document.body.classList.contains('dark')){
        icon.innerHTML = '☀️';
    } else {
        icon.innerHTML = '🌙';
    }
}
</script>

</body>
</html>
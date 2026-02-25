<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Super Admin - DIVTIK</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
background:#f4f6f9;
font-family:'Segoe UI';
}

.navbar{
background:linear-gradient(135deg,#0B2C52,#071A33);
}

.sidebar{
width:240px;
height:100vh;
position:fixed;
background:#0B2C52;
padding-top:20px;
color:white;
}

.sidebar a{
display:block;
padding:12px 20px;
color:white;
text-decoration:none;
transition:.3s;
}

.sidebar a:hover{
background:rgba(255,255,255,0.1);
}

.content{
margin-left:240px;
padding:30px;
}

.card-modern{
border:none;
border-radius:16px;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
transition:.3s;
}

.card-modern:hover{
transform:translateY(-4px);
}
</style>
</head>

<body>

<div class="sidebar">

    <div class="text-center mb-4">
        <img src="{{ asset('images/logo-divtik.png') }}" width="60">
        <h6 class="mt-2">DIVTIK</h6>
    </div>

    <a href="{{ route('super.admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('super.admin.users') }}">
        <i class="bi bi-people"></i> Manajemen Admin
    </a>

    <a href="{{ route('admin.barang') }}">
        <i class="bi bi-box"></i> Manajemen Barang
    </a>

    <a href="#">
        <i class="bi bi-clock-history"></i> Activity Log
    </a>

    <a href="{{ route('home') }}">
        <i class="bi bi-globe"></i> Website
    </a>

</div>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
        <div class="ms-auto dropdown">
            <a class="text-white text-decoration-none dropdown-toggle"
               data-bs-toggle="dropdown"
               style="cursor:pointer;">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-item text-muted small">
                    Role: {{ auth()->user()->role }}
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="content" style="margin-top:70px;">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

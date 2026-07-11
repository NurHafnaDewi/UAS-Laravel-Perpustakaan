<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
   <style>

body{
    background:linear-gradient(180deg,#f8fffd,#eef7ff,#ffffff);
    font-family:'Segoe UI',sans-serif;
    min-height:100vh;
}

/* ================= NAVBAR ================= */

.navbar{
    background:linear-gradient(90deg,#163172,#2a5caa)!important;
    box-shadow:0 8px 25px rgba(0,0,0,.10);
}

.navbar-brand{
    font-weight:700;
    font-size:22px;
}

.nav-link{
    color:#fff!important;
    margin-left:10px;
    padding:8px 14px!important;
    border-radius:10px;
    transition:.3s;
}

.nav-link:hover{
    background:rgba(255,255,255,.15);
}

/* ================= CONTAINER ================= */

.container,
.container-fluid{
    margin-top:35px;
}

/* ================= CARD ================= */

.card{
    border:none;
    border-radius:18px;
    background:#fff;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.card-header{
    background:linear-gradient(90deg,#63c7b2,#2a5caa)!important;
    color:#fff;
    border:none;
    padding:15px 20px;
    font-size:18px;
    font-weight:600;
}

/* ================= TABLE ================= */

.table{
    background:#fff;
}

.table thead{
    background:linear-gradient(90deg,#63c7b2,#2a5caa);
    color:#fff;
}

.table thead th{
    color:#fff;
    border:none;
}

.table tbody tr:hover{
    background:#eefaf7;
}

/* ================= BUTTON ================= */

.btn{
    border-radius:10px;
}

.btn-primary{
    background:#2a5caa;
    border:none;
}

.btn-primary:hover{
    background:#163172;
}

.btn-success{
    background:#63c7b2;
    border:none;
}

.btn-success:hover{
    background:#4fb29d;
}

/* ================= ALERT ================= */

.alert-primary{
    background:linear-gradient(90deg,#d7fff4,#eef7ff);
    border:none;
    color:#163172;
}

/* ================= FOOTER ================= */

footer{
    margin-top:60px;
    text-align:center;
    color:#666;
    font-size:14px;
}

.btn-warning {
    color: #000 !important;
}

.btn-danger {
    color: #fff !important;
}

.btn-info {
    color: #000 !important;
}
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="/dashboard">
            📚 Perpustakaan Sekolah
        </a>

        <div>
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('buku.index') }}">
                        Buku
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('anggota.index') }}">
                        Anggota
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('peminjaman.index') }}">
                        Peminjaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/laporan">
                        Laporan
                    </a>
                </li>
<li class="nav-item">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-link btn btn-link">
            Logout
        </button>
    </form>
</li>
            </ul>
        </div>

    </div>
</nav>


<div class="container">
    @yield('content')
</div>


</body>
</html>
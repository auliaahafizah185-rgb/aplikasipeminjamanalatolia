<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Aplikasi Peminjaman Alat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#0f172a;
    overflow-x:hidden;
}

/* NAVBAR */
.navbar{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
}

.navbar-brand{
    font-weight:700;
    color:white !important;
}

.nav-link{
    color:white !important;
    margin-left:15px;
}

/* HERO */
.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    position:relative;
    overflow:hidden;
    background:
    radial-gradient(circle at top left,#7c3aed 0%,transparent 35%),
    radial-gradient(circle at bottom right,#2563eb 0%,transparent 35%),
    #0f172a;
}

.hero::before{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:#7c3aed;
    filter:blur(150px);
    opacity:.3;
    top:-100px;
    left:-100px;
}

.hero::after{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:#2563eb;
    filter:blur(150px);
    opacity:.3;
    bottom:-100px;
    right:-100px;
}

.hero-content{
    position:relative;
    z-index:10;
}

.hero h1{
    color:white;
    font-size:60px;
    font-weight:700;
    line-height:1.2;
}

.hero h1 span{
    color:#60a5fa;
}

.hero p{
    color:#cbd5e1;
    margin-top:20px;
    font-size:18px;
}

.btn-custom{
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    border:none;
    color:white;
    padding:14px 35px;
    border-radius:50px;
    margin-top:20px;
    font-weight:600;
    transition:.3s;
}

.btn-custom:hover{
    transform:translateY(-3px);
}

/* CARD FITUR */
.features{
    padding:100px 0;
    background:#111827;
}

.section-title{
    text-align:center;
    color:white;
    margin-bottom:50px;
}

.feature-card{
    background:#1e293b;
    border:none;
    border-radius:20px;
    padding:30px;
    text-align:center;
    color:white;
    transition:.3s;
    height:100%;
}

.feature-card:hover{
    transform:translateY(-10px);
}

.feature-icon{
    font-size:50px;
    margin-bottom:20px;
}

/* FOOTER */
footer{
    background:#0f172a;
    color:#94a3b8;
    text-align:center;
    padding:20px;
}

@media(max-width:768px){

.hero{
    text-align:center;
}

.hero h1{
    font-size:40px;
}

}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
    <a class="navbar-brand" href="#">
        📦 SIPA
    </a>

    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
        ☰
    </button>

    <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a href="#fitur" class="nav-link">Fitur</a>
            </li>
            <li class="nav-item">
                <a href="/login" class="nav-link">Login</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">
<div class="row align-items-center">

<div class="col-lg-6 hero-content">
    <h1>
        Sistem Informasi
        <span>Peminjaman Alat</span>
    </h1>

    <p>
        Kelola data alat, peminjaman, pengembalian,
        dan laporan dengan lebih mudah, cepat,
        serta terorganisir.
    </p>

    <a href="/login" class="btn btn-custom">
        Mulai Sekarang
    </a>
</div>

<div class="col-lg-6 text-center">
    <img src="https://cdn-icons-png.flaticon.com/512/2784/2784445.png"
         class="img-fluid"
         style="max-width:450px;">
</div>

</div>
</div>
</section>

<!-- FITUR -->
<section class="features" id="fitur">

<div class="container">

<h2 class="section-title">
    Fitur Utama
</h2>

<div class="row g-4">

<div class="col-md-4">
    <div class="feature-card">
        <div class="feature-icon">📦</div>
        <h4>Manajemen Alat</h4>
        <p>Kelola data alat dengan mudah dan terstruktur.</p>
    </div>
</div>

<div class="col-md-4">
    <div class="feature-card">
        <div class="feature-icon">📝</div>
        <h4>Peminjaman</h4>
        <p>Proses peminjaman lebih cepat dan efisien.</p>
    </div>
</div>

<div class="col-md-4">
    <div class="feature-card">
        <div class="feature-icon">📊</div>
        <h4>Laporan</h4>
        <p>Laporan otomatis dan mudah dicetak.</p>
    </div>
</div>

</div>
</div>

</section>

<footer>
    © 2026 Aplikasi Peminjaman Alat - Aulia Hafizah
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
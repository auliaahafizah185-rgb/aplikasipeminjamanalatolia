<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>@yield('title', 'Aplikasi Peminjaman Alat')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root{
    --sidebar-width:280px;
}

/* =========================
   BODY
========================= */

body{
    margin:0;
    min-height:100vh;
    overflow-x:hidden;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(
        135deg,
        #4f46e5,
        #7c3aed,
        #ec4899
    );
}

/* =========================
   SIDEBAR
========================= */

.sidebar{
    width:var(--sidebar-width);
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    overflow-y:auto;
    z-index:1000;

    background:linear-gradient(
        180deg,
        #081229,
        #0b1735,
        #122a5c
    );

    box-shadow:5px 0 30px rgba(0,0,0,.25);
}

/* =========================
   CONTENT
========================= */

.content{
    margin-left:var(--sidebar-width);
    min-height:100vh;
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(10px);
}

/* =========================
   TOPBAR
========================= */

.topbar{
    background:white;
    height:80px;

    display:flex;
    align-items:center;
    justify-content:space-between;

    padding:0 30px;

    box-shadow:0 2px 15px rgba(0,0,0,.08);

    position:sticky;
    top:0;
    z-index:999;
}

.topbar h5{
    font-weight:700;
    margin:0;
}

/* =========================
   PAGE CONTENT
========================= */

.page-content{
    padding:30px;
}

/* =========================
   CARD
========================= */

.card,
.card-modern{
    border:none;
    border-radius:20px;
    overflow:hidden;

    box-shadow:0 10px 30px rgba(0,0,0,.08);

    transition:.3s ease;
}

.card:hover,
.card-modern:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 40px rgba(0,0,0,.12);
}

/* =========================
   STAT CARD
========================= */

.stat-card{
    border:none;
    border-radius:20px;
    color:white;
}

.total{
    background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
    );
}

.tersedia{
    background:linear-gradient(
        135deg,
        #10b981,
        #059669
    );
}

.dipinjam{
    background:linear-gradient(
        135deg,
        #f59e0b,
        #d97706
    );
}

.rusak{
    background:linear-gradient(
        135deg,
        #ef4444,
        #dc2626
    );
}

/* =========================
   BUTTON
========================= */

.btn{
    border-radius:12px;
    transition:.3s;
}

.btn:hover{
    transform:translateY(-2px);
}

/* =========================
   TABLE
========================= */

.table{
    vertical-align:middle;
}

.table thead{
    background:#f8fafc;
}

.table tbody tr{
    transition:.2s;
}

.table tbody tr:hover{
    background:#f8fafc;
}

/* =========================
   SCROLLBAR
========================= */

::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-thumb{
    background:#94a3b8;
    border-radius:10px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:991px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .content{
        margin-left:0;
    }

    .topbar{
        padding:15px;
    }

    .page-content{
        padding:15px;
    }
}

</style>

</head>

<body>

@include('layouts.sidebar')

<div class="content">

    <div class="topbar">

        <div>
            <h5>
                Sistem Peminjaman Alat
            </h5>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>

    </div>

    <div class="page-content">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
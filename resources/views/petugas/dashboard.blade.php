<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f7fb;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            background:#1e293b;
            color:white;
        }

        .sidebar h4{
            padding:20px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,.1);
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 20px;
            transition:.3s;
        }

        .sidebar a:hover{
            background:#334155;
        }

        .main{
            margin-left:250px;
        }

        .navbar-custom{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
        }

        .card-dashboard{
            border:none;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,.08);
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Petugas</h4>

        <a href="#">🏠 Dashboard</a>
        <a href="#">📦 Data Peminjaman</a>
        <a href="#">🔧 Data Alat</a>
        <a href="#">👥 Data User</a>
        <a href="#">📄 Laporan</a>

        <form action="{{ route('logout') }}" method="POST" class="p-3">
            @csrf
            <button class="btn btn-danger w-100">
                Logout
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-custom px-4">
            <div class="container-fluid">
                <h5 class="mb-0">Dashboard Petugas</h5>

                <div class="ms-auto">
                    <span class="fw-bold">
                        {{ Auth::user()->name }}
                    </span>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">

            <h3 class="mb-4">
                Selamat Datang, {{ Auth::user()->name }}
            </h3>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <div class="card card-dashboard bg-primary text-white">
                        <div class="card-body">
                            <h5>Total Alat</h5>
                            <h2>25</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card card-dashboard bg-success text-white">
                        <div class="card-body">
                            <h5>Total Peminjaman</h5>
                            <h2>12</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card card-dashboard bg-warning text-white">
                        <div class="card-body">
                            <h5>Total User</h5>
                            <h2>8</h2>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card card-dashboard mt-4">
                <div class="card-body">
                    <h5>Informasi</h5>
                    <p>
                        Selamat datang di Sistem Peminjaman Alat Laboratorium.
                        Gunakan menu di sebelah kiri untuk mengelola data.
                    </p>
                </div>
            </div>

        </div>

    </div>

</body>
</html>
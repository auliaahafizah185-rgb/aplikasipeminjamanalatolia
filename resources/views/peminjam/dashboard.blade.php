@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')

<div class="container-fluid">

    <!-- HERO -->
    <div class="hero-card mb-4">
        <div class="row align-items-center">

            <div class="col-md-8">
                <h1 class="fw-bold mb-2">
                    Halo, {{ Auth::user()->nama }} 👋
                </h1>

                <p class="mb-0">
                    Selamat datang di Sistem Peminjaman Alat.
                    Lakukan peminjaman alat dengan mudah dan cepat.
                </p>
            </div>

            <div class="col-md-4 text-end">
                <i class="bi bi-person-workspace hero-icon"></i>
            </div>

        </div>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-lg-4">

            <div class="card stat-card stat-blue">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small>Total Peminjaman</small>
                            <h2 class="fw-bold mb-0">
                                {{ $totalPeminjaman ?? 0 }}
                            </h2>
                        </div>

                        <i class="bi bi-journal-text fs-1"></i>

                    </div>

                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="card stat-card stat-orange">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small>Sedang Dipinjam</small>
                            <h2 class="fw-bold mb-0">
                                {{ $sedangDipinjam ?? 0 }}
                            </h2>
                        </div>

                        <i class="bi bi-box-arrow-right fs-1"></i>

                    </div>

                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="card stat-card stat-green">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small>Sudah Dikembalikan</small>
                            <h2 class="fw-bold mb-0">
                                {{ $dikembalikan ?? 0 }}
                            </h2>
                        </div>

                        <i class="bi bi-check-circle fs-1"></i>

                    </div>

                </div>
            </div>

        </div>

    </div>

    <div class="row">

        <!-- INFORMASI -->
        <div class="col-lg-8">

            <div class="card dashboard-card">

                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">
                        Informasi Peminjaman
                    </h5>
                </div>

                <div class="card-body">

                    <div class="alert alert-primary border-0">
                        Selamat datang di aplikasi peminjaman alat.
                    </div>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item">
                            📦 Ajukan peminjaman alat
                        </li>

                        <li class="list-group-item">
                            📋 Lihat riwayat peminjaman
                        </li>

                        <li class="list-group-item">
                            🔔 Pantau status peminjaman
                        </li>

                        <li class="list-group-item">
                            ✅ Konfirmasi pengembalian alat
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <!-- MENU CEPAT -->
        <div class="col-lg-4">

            <div class="card dashboard-card">

                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">
                        Menu Cepat
                    </h5>
                </div>

                <div class="card-body d-grid gap-3">

                    <a href="#"
                        class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle"></i>
                        Ajukan Peminjaman
                    </a>

                    <a href="#"
                        class="btn btn-success btn-lg">
                        <i class="bi bi-clock-history"></i>
                        Riwayat Peminjaman
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

.hero-card{
    background:linear-gradient(135deg,#2563eb,#7c3aed,#ec4899);
    color:white;
    border-radius:25px;
    padding:40px;
    box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.hero-icon{
    font-size:90px;
    opacity:.3;
}

.stat-card{
    border:none;
    border-radius:20px;
    color:white;
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-6px);
}

.stat-blue{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.stat-orange{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.stat-green{
    background:linear-gradient(135deg,#10b981,#059669);
}

.dashboard-card{
    border:none;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.list-group-item{
    border:none;
    padding:15px;
}

.btn{
    border-radius:12px;
}

</style>

@endsection
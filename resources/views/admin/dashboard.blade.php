@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="container-fluid">

    <!-- HERO SECTION -->
    <div class="card border-0 shadow-lg mb-4"
        style="background:linear-gradient(135deg,#2563eb,#7c3aed,#ec4899);border-radius:25px;">
        <div class="card-body text-white p-5">

            <h2 class="fw-bold mb-2">
                Selamat Datang 👋
            </h2>

            <p class="mb-0 fs-5">
                Sistem Informasi Peminjaman Alat
            </p>

            <small class="opacity-75">
                Kelola data alat, kategori dan peminjaman dengan mudah.
            </small>

        </div>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-lg-3 col-md-6">
            <div class="card stat-box bg-primary text-white">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small>Total Alat</small>
                            <h2 class="fw-bold mb-0">
                                {{ $totalAlat ?? 0 }}
                            </h2>
                        </div>

                        <i class="bi bi-tools display-5"></i>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card stat-box bg-success text-white">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small>Kategori</small>
                            <h2 class="fw-bold mb-0">
                                {{ $totalKategori ?? 0 }}
                            </h2>
                        </div>

                        <i class="bi bi-tags display-5"></i>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card stat-box bg-warning text-white">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small>Peminjaman</small>
                            <h2 class="fw-bold mb-0">
                                {{ $totalPeminjaman ?? 0 }}
                            </h2>
                        </div>

                        <i class="bi bi-box-arrow-right display-5"></i>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card stat-box bg-danger text-white">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <small>User</small>
                            <h2 class="fw-bold mb-0">
                                {{ $totalUser ?? 0 }}
                            </h2>
                        </div>

                        <i class="bi bi-people display-5"></i>

                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <!-- AKTIVITAS -->
        <div class="col-lg-8">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">
                        Aktivitas Sistem
                    </h5>
                </div>

                <div class="card-body">

                    <div class="alert alert-primary">
                        Sistem siap digunakan.
                    </div>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item">
                            📦 Kelola Data Alat
                        </li>

                        <li class="list-group-item">
                            🏷️ Kelola Kategori
                        </li>

                        <li class="list-group-item">
                            📋 Kelola Peminjaman
                        </li>

                        <li class="list-group-item">
                            📊 Monitoring Data
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <!-- MENU CEPAT -->
        <div class="col-lg-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">
                        Menu Cepat
                    </h5>
                </div>

                <div class="card-body d-grid gap-3">

                    <a href="{{ route('admin.alat.index') }}"
                        class="btn btn-primary">
                        <i class="bi bi-tools"></i>
                        Kelola Alat
                    </a>

                    <a href="{{ route('admin.peminjaman.index') }}"
                        class="btn btn-warning text-dark">
                        <i class="bi bi-box-arrow-right"></i>
                        Kelola Peminjaman
                    </a>

                </div>

            </div>

        </div>

    </div>
    ```

</div>

<style>
    .stat-box {
        border: none;
        border-radius: 20px;
        transition: .3s;
    }

    .stat-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, .15);
    }

    .card {
        border-radius: 20px;
    }

    .list-group-item {
        border: none;
        padding: 15px;
    }

    .btn {
        border-radius: 12px;
    }
</style>

@endsection
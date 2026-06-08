<!-- Sidebar -->
 
<aside class="sidebar bg-dark text-white vh-100">
    
    <!-- Brand Logo -->
    <div class="p-3 border-bottom border-secondary">
        <h4 class="fw-bold mb-0">
            <i class="fas fa-boxes text-primary"></i>
            AULIA
        </h4>
        <small class="text-muted">Inventory Management</small>
    </div>

    <!-- User Panel -->
    <div class="d-flex align-items-center p-3 border-bottom border-secondary">
        <div class="bg-primary rounded-circle d-flex justify-content-center align-items-center fw-bold"
             style="width:50px;height:50px;">
            AD
        </div>

        <div class="ms-3">
            <div class="fw-semibold">Administrator</div>
            <small class="text-success">
                <i class="fas fa-circle" style="font-size:8px;"></i>
                Online
            </small>
        </div>
    </div>

    <!-- Menu -->
    <div class="mt-3">

        <div class="text-uppercase text-secondary small px-3 mb-2">
            Main Menu
        </div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link text-white">
                    <i class="fas fa-home me-2"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.alat.index') }}"
                   class="nav-link active-menu">
                    <i class="fas fa-tools me-2"></i>
                    Data Alat
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link text-white">
                    <i class="fas fa-tags me-2"></i>
                    Kategori
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.peminjaman.index') }}"
                   class="nav-link text-white">
                    <i class="fas fa-handshake me-2"></i>
                    Peminjaman
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link text-white">
                    <i class="fas fa-undo me-2"></i>
                    Pengembalian
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link text-white">
                    <i class="fas fa-users me-2"></i>
                    Users
                </a>
            </li>

        </ul>

    </div>

    <!-- Footer Card -->
    <div class="p-3 mt-auto">
        <div class="card bg-primary border-0 shadow">
            <div class="card-body">
                <h6 class="mb-1">
                    <i class="fas fa-info-circle"></i>
                    Sistem Inventaris
                </h6>
                <small>
                    Kelola data alat dengan mudah dan cepat.
                </small>
            </div>
        </div>
    </div>

</aside>
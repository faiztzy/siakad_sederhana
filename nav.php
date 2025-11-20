<?php
// Mendapatkan nama file halaman saat ini untuk penanda "Active"
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* Custom Gradient Navbar */
    .navbar-custom {
        background: linear-gradient(90deg, #0d6efd 0%, #0a58ca 100%);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    /* Highlight menu yang sedang aktif */
    .navbar-dark .navbar-nav .nav-link.active {
        color: #fff;
        font-weight: 700;
        border-bottom: 2px solid #fff;
    }
    
    /* Hover effect */
    .navbar-dark .navbar-nav .nav-link:hover {
        color: #e9ecef;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-university me-2"></i>PORTAL SIAKAD
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">
                        <i class="fas fa-file-invoice me-1"></i> Transkrip
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'prodi.php') ? 'active' : ''; ?>" href="prodi.php">
                        <i class="fas fa-graduation-cap me-1"></i> Prodi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'jadwal.php') ? 'active' : ''; ?>" href="jadwal.php">
                        <i class="fas fa-calendar-alt me-1"></i> Jadwal
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'mahasiswa.php' || $current_page == 'manage.php') ? 'active' : ''; ?>" href="mahasiswa.php">
                        <i class="fas fa-users me-1"></i> Mahasiswa
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'nilai.php') ? 'active' : ''; ?>" href="nilai.php">
                        <i class="fas fa-chart-line me-1"></i> Nilai
                    </a>
                </li>
            </ul>

            
        </div>
    </div>
</nav>
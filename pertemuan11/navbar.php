<?php
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">SMK Coding - PPDB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($halaman_aktif === 'index.php') ? 'active' : ''; ?>" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($halaman_aktif === 'form-daftar.php') ? 'active' : ''; ?>" href="form-daftar.php">Daftar Baru</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($halaman_aktif === 'list-siswa.php' || $halaman_aktif === 'form-edit.php') ? 'active' : ''; ?>" href="list-siswa.php">Pendaftar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php
$halaman_aktif = basename($_SERVER['PHP_SELF']);
$level_login   = $_SESSION['level'] ?? '';
$nama_login    = $_SESSION['nama'] ?? ($_SESSION['username'] ?? '');
$link_beranda  = halaman_dashboard_by_level($level_login);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?php echo $link_beranda; ?>">SMK Coding - PPDB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($halaman_aktif === $link_beranda) ? 'active' : ''; ?>" href="<?php echo $link_beranda; ?>">Dashboard</a>
                </li>
                <?php if (in_array($level_login, ['admin', 'pegawai'], true)) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($halaman_aktif === 'form-daftar.php') ? 'active' : ''; ?>" href="form-daftar.php">Daftar Baru</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($halaman_aktif === 'list-siswa.php' || $halaman_aktif === 'form-edit.php') ? 'active' : ''; ?>" href="list-siswa.php">Data Pendaftar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="laporan_pdf.php">Download Laporan PDF</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 text-white">
                <span class="small"><?php echo htmlspecialchars($nama_login); ?></span>
                <span class="badge <?php echo kelas_badge_level($level_login); ?> text-uppercase">
                    <?php echo htmlspecialchars($level_login); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm ms-2">Logout</a>
            </div>
        </div>
    </div>
</nav>

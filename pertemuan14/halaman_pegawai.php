<?php
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['pegawai']);

$ringkasan      = ambil_ringkasan_ppdb($koneksi);
$pendaftar_list = ambil_daftar_pendaftar($koneksi);
$pesan          = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pegawai | PPDB SMK Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-5">
        <?php if ($pesan === 'akses_ditolak') : ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                Hanya Admin yang dapat mengakses fitur tersebut.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h4 class="mb-1 fw-bold">Halaman Pegawai</h4>
                    <p class="mb-0 text-muted">
                        Halo <strong><?php echo htmlspecialchars($_SESSION['nama']); ?></strong>, Anda login sebagai
                        <span class="badge bg-primary">pegawai</span> (Input Pendaftaran, Verifikasi Status, &amp; Laporan PDF).
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="form-daftar.php" class="btn btn-primary">+ Input Pendaftaran</a>
                    <a href="list-siswa.php" class="btn btn-outline-primary">Cari Pendaftar</a>
                    <a href="laporan_pdf.php" class="btn btn-danger">Download PDF</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="text-muted small">Total Pendaftar</div>
                        <div class="fs-3 fw-bold text-primary"><?php echo $ringkasan['total']; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="text-muted small">Diterima</div>
                        <div class="fs-3 fw-bold text-success"><?php echo $ringkasan['diterima']; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="text-muted small">Menunggu Verifikasi</div>
                        <div class="fs-3 fw-bold text-warning"><?php echo $ringkasan['menunggu']; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Verifikasi Data Pendaftar</h5>
                <span class="text-muted small">Pegawai dapat menambah dan mengedit data</span>
            </div>
            <div class="card-body p-0">
                <?php include("tabel_pendaftar.php"); ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

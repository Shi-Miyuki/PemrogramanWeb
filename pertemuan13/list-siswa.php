<?php
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['admin', 'pegawai', 'pengurus']);

$cari           = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$status_pesan   = $_GET['status'] ?? '';
$pendaftar_list = ambil_daftar_pendaftar($koneksi, $cari);
$bisa_tambah    = in_array($_SESSION['level'], ['admin', 'pegawai'], true);

$pesan_alert = [
    'sukses_tambah' => 'Data pendaftar baru berhasil disimpan.',
    'sukses_edit'   => 'Perubahan data siswa berhasil disimpan.',
    'sukses_hapus'  => 'Data siswa berhasil dihapus.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar | PPDB SMK Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-5">
        <?php if (isset($pesan_alert[$status_pesan])) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $pesan_alert[$status_pesan]; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="mb-0 fw-semibold">Data Pendaftar</h4>
                <?php if ($bisa_tambah) : ?>
                    <a href="form-daftar.php" class="btn btn-primary btn-sm">+ Tambah Baru</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-sm-6 col-md-4">
                        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama / no. daftar / asal sekolah..." value="<?php echo htmlspecialchars($cari); ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
                        <?php if ($cari !== '') : ?>
                            <a href="list-siswa.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>

                <?php include("tabel_pendaftar.php"); ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

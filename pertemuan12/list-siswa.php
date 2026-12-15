<?php
include_once("config.php");
include_once("helpers.php");

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$status_pesan = $_GET['status'] ?? '';

$sql = "SELECT c.*, j.kode_jurusan, j.nama_jurusan
        FROM calon_siswa c
        JOIN jurusan j ON c.id_jurusan = j.id_jurusan";

if ($cari !== '') {
    $sql .= " WHERE c.nama LIKE ? OR c.no_pendaftaran LIKE ? OR c.sekolah_asal LIKE ?";
}
$sql .= " ORDER BY c.id ASC";

if ($cari !== '') {
    $like = "%" . $cari . "%";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
} else {
    $query = mysqli_query($db, $sql);
}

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
    <title>Siswa Yang Sudah Mendaftar | SMK Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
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
                <h4 class="mb-0 fw-semibold">Siswa yang Sudah Mendaftar</h4>
                <a href="form-daftar.php" class="btn btn-primary btn-sm">+ Tambah Baru</a>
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

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>No. Daftar</th>
                                <th>Nama</th>
                                <th>JK</th>
                                <th>Sekolah Asal</th>
                                <th>Jurusan</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($query) === 0) :
                            ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">Belum ada data pendaftar.</td>
                                </tr>
                            <?php
                            else :
                                while ($siswa = mysqli_fetch_assoc($query)) :
                                    $jk_singkat = ($siswa['jenis_kelamin'] === 'Laki-laki') ? 'L' : 'P';
                                    $badge_status = kelas_badge_status($siswa['status_pendaftaran']);
                                    $foto_path = (!empty($siswa['foto']) && is_file(__DIR__ . '/uploads/' . $siswa['foto']))
                                        ? 'uploads/' . rawurlencode($siswa['foto'])
                                        : '';
                            ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <?php if ($foto_path !== '') : ?>
                                                <a href="<?php echo $foto_path; ?>" target="_blank">
                                                    <img src="<?php echo $foto_path; ?>" alt="Foto" width="44" height="44" class="rounded object-fit-cover border">
                                                </a>
                                            <?php else : ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><code><?php echo htmlspecialchars($siswa['no_pendaftaran']); ?></code></td>
                                        <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                                        <td><?php echo $jk_singkat; ?></td>
                                        <td><?php echo htmlspecialchars($siswa['sekolah_asal']); ?></td>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($siswa['kode_jurusan']); ?></span></td>
                                        <td><span class="badge <?php echo $badge_status; ?>"><?php echo htmlspecialchars($siswa['status_pendaftaran']); ?></span></td>
                                        <td>
                                            <a href="form-edit.php?id=<?php echo (int)$siswa['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="hapus.php?id=<?php echo (int)$siswa['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

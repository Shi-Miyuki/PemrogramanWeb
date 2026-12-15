<?php
include_once("config.php");

$ringkasan = mysqli_fetch_assoc(mysqli_query($db, "SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN status_pendaftaran = 'Diterima' THEN 1 ELSE 0 END) AS diterima,
    SUM(CASE WHEN status_pendaftaran = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu
FROM calon_siswa"));

$daftar_jurusan = mysqli_query($db, "SELECT j.kode_jurusan, j.nama_jurusan, j.kuota, COUNT(c.id) AS pendaftar
    FROM jurusan j
    LEFT JOIN calon_siswa c ON j.id_jurusan = c.id_jurusan
    GROUP BY j.id_jurusan
    ORDER BY j.id_jurusan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru | SMK Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include("navbar.php"); ?>

    <div class="container pb-5">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4 text-center">
                <p class="text-muted mb-1">Pendaftaran Siswa Baru</p>
                <h1 class="h3 fw-bold mb-2">SMK Coding</h1>
                <p class="text-secondary mb-4">Sistem sederhana pendaftaran calon siswa baru berbasis PHP &amp; MySQL.</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="form-daftar.php" class="btn btn-primary">Daftar Baru</a>
                    <a href="list-siswa.php" class="btn btn-outline-primary">Lihat Pendaftar</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="text-muted small">Total Pendaftar</div>
                        <div class="fs-3 fw-bold text-primary"><?php echo (int)($ringkasan['total'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="text-muted small">Diterima</div>
                        <div class="fs-3 fw-bold text-success"><?php echo (int)($ringkasan['diterima'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="text-muted small">Menunggu Verifikasi</div>
                        <div class="fs-3 fw-bold text-warning"><?php echo (int)($ringkasan['menunggu'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Kompetensi Keahlian (Jurusan)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th>Nama Jurusan</th>
                                <th>Kuota</th>
                                <th>Pendaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($j = mysqli_fetch_assoc($daftar_jurusan)) : ?>
                                <tr>
                                    <td class="ps-3"><span class="badge bg-secondary"><?php echo htmlspecialchars($j['kode_jurusan']); ?></span></td>
                                    <td><?php echo htmlspecialchars($j['nama_jurusan']); ?></td>
                                    <td><?php echo (int)$j['kuota']; ?></td>
                                    <td><?php echo (int)$j['pendaftar']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

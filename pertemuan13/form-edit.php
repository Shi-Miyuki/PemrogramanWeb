<?php
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['admin', 'pegawai']);

if (!isset($_GET['id'])) {
    header("Location: list-siswa.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = mysqli_prepare($koneksi, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$siswa) {
    die("Data tidak ditemukan.");
}

$jurusan_list = ambil_semua_jurusan($koneksi);
$error = $_GET['error'] ?? '';
$foto_path = (!empty($siswa['foto']) && is_file(__DIR__ . '/uploads/' . $siswa['foto']))
    ? 'uploads/' . rawurlencode($siswa['foto'])
    : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa | PPDB SMK Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-semibold">Edit Data Siswa</h4>
                        <span class="badge bg-secondary"><?php echo htmlspecialchars($siswa['no_pendaftaran']); ?></span>
                    </div>
                    <div class="card-body p-4">
                        <form action="proses-edit.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo (int)$siswa['id']; ?>">

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-block">Jenis Kelamin</label>
                                <?php $jk = $siswa['jenis_kelamin']; ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="Laki-laki" <?php echo ($jk === 'Laki-laki') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="jkL">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="Perempuan" <?php echo ($jk === 'Perempuan') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="jkP">Perempuan</label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="agama" class="form-label">Agama</label>
                                    <select class="form-select" id="agama" name="agama" required>
                                        <?php foreach (daftar_agama() as $opsi) : ?>
                                            <option value="<?php echo $opsi; ?>" <?php echo ($siswa['agama'] === $opsi) ? 'selected' : ''; ?>>
                                                <?php echo $opsi; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_jurusan" class="form-label">Pilihan Jurusan</label>
                                    <select class="form-select" id="id_jurusan" name="id_jurusan" required>
                                        <?php foreach ($jurusan_list as $j) : ?>
                                            <option value="<?php echo (int)$j['id_jurusan']; ?>" <?php echo ((int)$siswa['id_jurusan'] === (int)$j['id_jurusan']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($j['kode_jurusan'] . " - " . $j['nama_jurusan']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sekolah_asal" class="form-label">Sekolah Asal</label>
                                    <input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" value="<?php echo htmlspecialchars($siswa['sekolah_asal']); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="no_hp" class="form-label">No. HP / WhatsApp</label>
                                    <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($siswa['no_hp']); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="status_pendaftaran" class="form-label">Status Pendaftaran</label>
                                <select class="form-select" id="status_pendaftaran" name="status_pendaftaran" required>
                                    <?php foreach (daftar_status() as $st) : ?>
                                        <option value="<?php echo $st; ?>" <?php echo ($siswa['status_pendaftaran'] === $st) ? 'selected' : ''; ?>>
                                            <?php echo $st; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Pas Foto</label>
                                <?php if ($foto_path !== '') : ?>
                                    <div class="mb-2">
                                        <img src="<?php echo $foto_path; ?>" alt="Foto saat ini" class="foto-preview">
                                    </div>
                                <?php endif; ?>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">Kosongkan jika tidak ingin mengganti foto (JPG/PNG/WEBP, maks. 2 MB).</div>
                            </div>

                            <div class="d-flex gap-2 pt-2">
                                <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="list-siswa.php" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

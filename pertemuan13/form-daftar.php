<?php
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['admin', 'pegawai']);

$jurusan_list = ambil_semua_jurusan($koneksi);
$error        = $_GET['error'] ?? '';
$link_kembali = halaman_dashboard_by_level($_SESSION['level']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran | PPDB SMK Coding</title>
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
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-semibold">Formulir Pendaftaran</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="proses-pendaftaran.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-block">Jenis Kelamin</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="Laki-laki" required>
                                    <label class="form-check-label" for="jkL">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="Perempuan" required>
                                    <label class="form-check-label" for="jkP">Perempuan</label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="agama" class="form-label">Agama</label>
                                    <select class="form-select" id="agama" name="agama" required>
                                        <option value="">-- Pilih Agama --</option>
                                        <?php foreach (daftar_agama() as $opsi) : ?>
                                            <option value="<?php echo $opsi; ?>"><?php echo $opsi; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_jurusan" class="form-label">Pilihan Jurusan</label>
                                    <select class="form-select" id="id_jurusan" name="id_jurusan" required>
                                        <option value="">-- Pilih Jurusan --</option>
                                        <?php foreach ($jurusan_list as $j) : ?>
                                            <option value="<?php echo (int)$j['id_jurusan']; ?>">
                                                <?php echo htmlspecialchars($j['kode_jurusan'] . " - " . $j['nama_jurusan']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sekolah_asal" class="form-label">Sekolah Asal</label>
                                    <input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" placeholder="Contoh: SMPN 1 Jakarta" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="no_hp" class="form-label">No. HP / WhatsApp</label>
                                    <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Pas Foto</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" required>
                                <div class="form-text">Format JPG, PNG, atau WEBP (maksimal 2 MB).</div>
                            </div>

                            <div class="d-flex gap-2 pt-2">
                                <button type="submit" name="daftar" class="btn btn-primary">Daftar</button>
                                <a href="<?php echo $link_kembali; ?>" class="btn btn-outline-secondary">Kembali</a>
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

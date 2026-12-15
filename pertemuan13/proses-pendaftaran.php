<?php
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['admin', 'pegawai']);

if (isset($_POST['daftar'])) {
    $nama         = trim($_POST['nama']);
    $alamat       = trim($_POST['alamat']);
    $jk           = $_POST['jenis_kelamin'];
    $agama        = $_POST['agama'];
    $sekolah_asal = trim($_POST['sekolah_asal']);
    $no_hp        = trim($_POST['no_hp']);
    $id_jurusan   = (int)$_POST['id_jurusan'];

    $hasil_upload = upload_foto_siswa($_FILES['foto'] ?? []);
    if (!$hasil_upload['ok']) {
        header("Location: form-daftar.php?error=" . urlencode($hasil_upload['error']));
        exit;
    }
    $foto = $hasil_upload['filename'];

    $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM calon_siswa"));
    $no_pendaftaran = sprintf("PPDB-%s-%04d", date("Y"), (int)$row['next_id']);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO calon_siswa
        (no_pendaftaran, nama, alamat, jenis_kelamin, agama, sekolah_asal, no_hp, id_jurusan, foto)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssssis", $no_pendaftaran, $nama, $alamat, $jk, $agama, $sekolah_asal, $no_hp, $id_jurusan, $foto);
    $query = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($query) {
        header("Location: list-siswa.php?status=sukses_tambah");
        exit;
    } else {
        hapus_file_foto($foto);
        die("Gagal menyimpan data.");
    }
} else {
    header("Location: form-daftar.php");
    exit;
}

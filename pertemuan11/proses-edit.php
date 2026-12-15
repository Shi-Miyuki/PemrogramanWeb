<?php
include("config.php");

if (isset($_POST['simpan'])) {
    $id           = (int)$_POST['id'];
    $nama         = trim($_POST['nama']);
    $alamat       = trim($_POST['alamat']);
    $jk           = $_POST['jenis_kelamin'];
    $agama        = $_POST['agama'];
    $sekolah_asal = trim($_POST['sekolah_asal']);
    $no_hp        = trim($_POST['no_hp']);
    $id_jurusan   = (int)$_POST['id_jurusan'];
    $status       = $_POST['status_pendaftaran'];

    $stmt = mysqli_prepare($db, "UPDATE calon_siswa
        SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ?, no_hp = ?, id_jurusan = ?, status_pendaftaran = ?
        WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssssisi", $nama, $alamat, $jk, $agama, $sekolah_asal, $no_hp, $id_jurusan, $status, $id);
    $query = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($query) {
        header("Location: list-siswa.php?status=sukses_edit");
        exit;
    } else {
        die("Gagal menyimpan perubahan.");
    }
} else {
    header("Location: list-siswa.php");
    exit;
}

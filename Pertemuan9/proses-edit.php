<?php
include("config.php");

if (isset($_POST['simpan'])) {
    $id = (int)$_POST['id'];
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];

    $stmt = mysqli_prepare($db, "UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssi", $nama, $alamat, $jk, $agama, $id);
    $query = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($query) {
        header("Location: list-siswa.php");
        exit;
    } else {
        die("Gagal menyimpan perubahan.");
    }
} else {
    header("Location: list-siswa.php");
    exit;
}

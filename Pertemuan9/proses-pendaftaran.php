<?php
include("config.php");

if (isset($_POST['daftar'])) {
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];

    $stmt = mysqli_prepare($db, "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $alamat, $jk, $agama);
    $query = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($query) {
        header("Location: list-siswa.php");
        exit;
    } else {
        die("Gagal menyimpan data.");
    }
} else {
    header("Location: form-daftar.php");
    exit;
}

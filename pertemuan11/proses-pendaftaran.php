<?php
include("config.php");

if (isset($_POST['daftar'])) {
    $nama         = trim($_POST['nama']);
    $alamat       = trim($_POST['alamat']);
    $jk           = $_POST['jenis_kelamin'];
    $agama        = $_POST['agama'];
    $sekolah_asal = trim($_POST['sekolah_asal']);
    $no_hp        = trim($_POST['no_hp']);
    $id_jurusan   = (int)$_POST['id_jurusan'];

    $row = mysqli_fetch_assoc(mysqli_query($db, "SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM calon_siswa"));
    $no_pendaftaran = sprintf("PPDB-%s-%04d", date("Y"), (int)$row['next_id']);

    $stmt = mysqli_prepare($db, "INSERT INTO calon_siswa
        (no_pendaftaran, nama, alamat, jenis_kelamin, agama, sekolah_asal, no_hp, id_jurusan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssssi", $no_pendaftaran, $nama, $alamat, $jk, $agama, $sekolah_asal, $no_hp, $id_jurusan);
    $query = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($query) {
        header("Location: list-siswa.php?status=sukses_tambah");
        exit;
    } else {
        die("Gagal menyimpan data.");
    }
} else {
    header("Location: form-daftar.php");
    exit;
}

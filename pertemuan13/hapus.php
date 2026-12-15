<?php
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['admin']);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt_cek = mysqli_prepare($koneksi, "SELECT foto FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt_cek, "i", $id);
    mysqli_stmt_execute($stmt_cek);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));
    mysqli_stmt_close($stmt_cek);

    $stmt = mysqli_prepare($koneksi, "DELETE FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $query = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($query) {
        if ($data) {
            hapus_file_foto($data['foto']);
        }
        header("Location: list-siswa.php?status=sukses_hapus");
        exit;
    } else {
        die("Gagal menghapus data.");
    }
} else {
    header("Location: list-siswa.php");
    exit;
}

<?php
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['admin', 'pegawai']);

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

    $stmt_lama = mysqli_prepare($koneksi, "SELECT foto FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt_lama, "i", $id);
    mysqli_stmt_execute($stmt_lama);
    $data_lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_lama));
    mysqli_stmt_close($stmt_lama);

    if (!$data_lama) {
        die("Data tidak ditemukan.");
    }

    $foto_lama = $data_lama['foto'];
    $hasil_upload = upload_foto_siswa($_FILES['foto'] ?? []);
    if (!$hasil_upload['ok']) {
        header("Location: form-edit.php?id=" . $id . "&error=" . urlencode($hasil_upload['error']));
        exit;
    }

    $foto_baru  = $hasil_upload['filename'];
    $foto_final = ($foto_baru !== null) ? $foto_baru : $foto_lama;

    $stmt = mysqli_prepare($koneksi, "UPDATE calon_siswa
        SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ?, no_hp = ?, id_jurusan = ?, foto = ?, status_pendaftaran = ?
        WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssssissi", $nama, $alamat, $jk, $agama, $sekolah_asal, $no_hp, $id_jurusan, $foto_final, $status, $id);
    $query = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($query) {
        if ($foto_baru !== null) {
            hapus_file_foto($foto_lama);
        }
        header("Location: list-siswa.php?status=sukses_edit");
        exit;
    } else {
        if ($foto_baru !== null) {
            hapus_file_foto($foto_baru);
        }
        die("Gagal menyimpan perubahan.");
    }
} else {
    header("Location: list-siswa.php");
    exit;
}

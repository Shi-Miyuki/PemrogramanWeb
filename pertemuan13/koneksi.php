<?php

$server = "localhost";
$user = "root";
$password = "240106"; // Sesuaikan dengan password MySQL Anda
$nama_database = "ppdb_smk_coding";

$koneksi = mysqli_connect($server, $user, $password);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS $nama_database");
mysqli_select_db($koneksi, $nama_database);

mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level ENUM('admin', 'pegawai', 'pengurus') NOT NULL
)");

// Seed 3 akun demo jika tabel user masih kosong
$cek_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user"));
if ((int)$cek_user['total'] === 0) {
    $akun_awal = [
        ['Administrator PPDB', 'admin', 'admin123', 'admin'],
        ['Pegawai TU', 'pegawai', 'pegawai123', 'pegawai'],
        ['Pengurus Yayasan', 'pengurus', 'pengurus123', 'pengurus'],
    ];

    $stmt_seed = mysqli_prepare($koneksi, "INSERT IGNORE INTO user (nama, username, password, level) VALUES (?, ?, ?, ?)");
    foreach ($akun_awal as $akun) {
        $hash = password_hash($akun[2], PASSWORD_DEFAULT);
        mysqli_stmt_bind_param($stmt_seed, "ssss", $akun[0], $akun[1], $hash, $akun[3]);
        mysqli_stmt_execute($stmt_seed);
    }
    mysqli_stmt_close($stmt_seed);
}

mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS jurusan (
    id_jurusan INT AUTO_INCREMENT PRIMARY KEY,
    kode_jurusan VARCHAR(10) NOT NULL UNIQUE,
    nama_jurusan VARCHAR(100) NOT NULL,
    kuota INT NOT NULL DEFAULT 36
)");

mysqli_query($koneksi, "INSERT IGNORE INTO jurusan (kode_jurusan, nama_jurusan, kuota) VALUES
    ('RPL', 'Rekayasa Perangkat Lunak', 36),
    ('TKJ', 'Teknik Komputer dan Jaringan', 36),
    ('DKV', 'Desain Komunikasi Visual', 32),
    ('SIJA', 'Sistem Informatika, Jaringan dan Aplikasi', 32)");

mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS calon_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_pendaftaran VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    agama VARCHAR(20) NOT NULL,
    sekolah_asal VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    id_jurusan INT NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status_pendaftaran ENUM('Menunggu', 'Diterima', 'Cadangan', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_jurusan) REFERENCES jurusan(id_jurusan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
)");

$cek_kolom_foto = mysqli_query($koneksi, "SHOW COLUMNS FROM calon_siswa LIKE 'foto'");
if ($cek_kolom_foto && mysqli_num_rows($cek_kolom_foto) === 0) {
    mysqli_query($koneksi, "ALTER TABLE calon_siswa ADD COLUMN foto VARCHAR(255) DEFAULT NULL AFTER id_jurusan");
}

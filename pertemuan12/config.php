<?php

$server = "localhost";
$user = "root";
$password = "240106"; // Sesuaikan dengan password MySQL Anda
$nama_database = "ppdb_smk_coding";

$db = mysqli_connect($server, $user, $password);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

mysqli_query($db, "CREATE DATABASE IF NOT EXISTS $nama_database");
mysqli_select_db($db, $nama_database);

mysqli_query($db, "CREATE TABLE IF NOT EXISTS jurusan (
    id_jurusan INT AUTO_INCREMENT PRIMARY KEY,
    kode_jurusan VARCHAR(10) NOT NULL UNIQUE,
    nama_jurusan VARCHAR(100) NOT NULL,
    kuota INT NOT NULL DEFAULT 36
)");

mysqli_query($db, "INSERT IGNORE INTO jurusan (kode_jurusan, nama_jurusan, kuota) VALUES
    ('RPL', 'Rekayasa Perangkat Lunak', 36),
    ('TKJ', 'Teknik Komputer dan Jaringan', 36),
    ('DKV', 'Desain Komunikasi Visual', 32),
    ('SIJA', 'Sistem Informatika, Jaringan dan Aplikasi', 32)");

mysqli_query($db, "CREATE TABLE IF NOT EXISTS calon_siswa (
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

// Pastikan kolom foto tersedia jika database sudah dibuat dari pertemuan11
$cek_kolom_foto = mysqli_query($db, "SHOW COLUMNS FROM calon_siswa LIKE 'foto'");
if ($cek_kolom_foto && mysqli_num_rows($cek_kolom_foto) === 0) {
    mysqli_query($db, "ALTER TABLE calon_siswa ADD COLUMN foto VARCHAR(255) DEFAULT NULL AFTER id_jurusan");
}

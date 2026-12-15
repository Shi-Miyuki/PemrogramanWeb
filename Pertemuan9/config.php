<?php

$server = "localhost";
$user = "root";
$password = "240106"; // Isi password MySQL Anda jika ada
$nama_database = "pendaftaran_siswa";

$db = mysqli_connect($server, $user, $password);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

mysqli_query($db, "CREATE DATABASE IF NOT EXISTS $nama_database");
mysqli_select_db($db, $nama_database);
mysqli_query($db, "CREATE TABLE IF NOT EXISTS calon_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(64) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    jenis_kelamin VARCHAR(16) NOT NULL,
    agama VARCHAR(16) NOT NULL
)");

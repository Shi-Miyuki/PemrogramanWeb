CREATE DATABASE IF NOT EXISTS ppdb_smk_coding;
USE ppdb_smk_coding;

CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level ENUM('admin', 'pegawai', 'pengurus') NOT NULL
);

INSERT IGNORE INTO user (nama, username, password, level) VALUES
('Administrator PPDB', 'admin', '$2y$12$53.vmPMxUaENoxHuFOyTN.tQH2WLEa19SuemogK7/lyciKP9Co2.S', 'admin'),
('Pegawai TU', 'pegawai', '$2y$12$1tAVENMPff8oFXc2Ue1BAeD19hJPci3vJ6VloxQV31Y/vSyxkZLVi', 'pegawai'),
('Pengurus Yayasan', 'pengurus', '$2y$12$Ze4YTAAZYUkn5n64dG1kXOShbLyC4tL1kYg92WxPdKd082ze7FqDO', 'pengurus');

CREATE TABLE IF NOT EXISTS jurusan (
    id_jurusan INT AUTO_INCREMENT PRIMARY KEY,
    kode_jurusan VARCHAR(10) NOT NULL UNIQUE,
    nama_jurusan VARCHAR(100) NOT NULL,
    kuota INT NOT NULL DEFAULT 36
);

INSERT IGNORE INTO jurusan (kode_jurusan, nama_jurusan, kuota) VALUES
('RPL', 'Rekayasa Perangkat Lunak', 36),
('TKJ', 'Teknik Komputer dan Jaringan', 36),
('DKV', 'Desain Komunikasi Visual', 32),
('SIJA', 'Sistem Informatika, Jaringan dan Aplikasi', 32);

CREATE TABLE IF NOT EXISTS calon_siswa (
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
);

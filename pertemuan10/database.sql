
CREATE DATABASE ppdb_online;
USE ppdb_online;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','siswa')
);

CREATE TABLE siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT UNIQUE,
    nisn VARCHAR(20) UNIQUE,
    nama_lengkap VARCHAR(100),
    jenis_kelamin ENUM('L','P'),
    tanggal_lahir DATE,
    alamat TEXT,
    asal_sekolah VARCHAR(100),
    no_hp VARCHAR(20),
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE jurusan (
    id_jurusan INT AUTO_INCREMENT PRIMARY KEY,
    kode_jurusan VARCHAR(10) UNIQUE,
    nama_jurusan VARCHAR(100),
    kuota INT,
    deskripsi TEXT
);

CREATE TABLE pendaftaran (
    id_pendaftaran INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT,
    id_jurusan INT,
    no_pendaftaran VARCHAR(30) UNIQUE,
    tahun_ajaran VARCHAR(9),
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('menunggu','diverifikasi','diterima','ditolak'),
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa),
    FOREIGN KEY (id_jurusan) REFERENCES jurusan(id_jurusan),
    UNIQUE (id_siswa, tahun_ajaran)
);

CREATE TABLE berkas (
    id_berkas INT AUTO_INCREMENT PRIMARY KEY,
    id_pendaftaran INT,
    jenis_berkas VARCHAR(50),
    nama_file VARCHAR(255),
    tanggal_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pendaftaran)
        REFERENCES pendaftaran(id_pendaftaran)
);

CREATE TABLE riwayat_status (
    id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
    id_pendaftaran INT,
    id_admin INT,
    status_sebelumnya VARCHAR(20),
    status_baru VARCHAR(20),
    catatan TEXT,
    tanggal_perubahan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pendaftaran)
        REFERENCES pendaftaran(id_pendaftaran),
    FOREIGN KEY (id_admin)
        REFERENCES users(id_user)
);

<?php

function daftar_agama(): array {
    return ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
}

function daftar_status(): array {
    return ['Menunggu', 'Diterima', 'Cadangan', 'Ditolak'];
}

function kelas_badge_status(string $status): string {
    return match ($status) {
        'Diterima' => 'bg-success',
        'Cadangan' => 'bg-info text-dark',
        'Ditolak'  => 'bg-danger',
        default    => 'bg-warning text-dark',
    };
}

function ambil_semua_jurusan(mysqli $db): array {
    $hasil = [];
    $query = mysqli_query($db, "SELECT id_jurusan, kode_jurusan, nama_jurusan, kuota FROM jurusan ORDER BY id_jurusan ASC");
    while ($row = mysqli_fetch_assoc($query)) {
        $hasil[] = $row;
    }
    return $hasil;
}

function upload_foto_siswa(array $file): array {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Gagal mengupload file foto.'];
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Ukuran foto maksimal 2 MB.'];
    }

    $ekstensi_diizinkan = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);

    if (!isset($ekstensi_diizinkan[$mime])) {
        return ['ok' => false, 'error' => 'Format foto harus JPG, PNG, atau WEBP.'];
    }

    $folder_upload = __DIR__ . '/uploads';
    if (!is_dir($folder_upload)) {
        mkdir($folder_upload, 0755, true);
    }

    $nama_file = 'foto_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi_diizinkan[$mime];
    $tujuan = $folder_upload . '/' . $nama_file;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan file foto ke server.'];
    }

    return ['ok' => true, 'filename' => $nama_file];
}

function hapus_file_foto(?string $nama_file): void {
    if ($nama_file === null || $nama_file === '') {
        return;
    }
    $path = __DIR__ . '/uploads/' . basename($nama_file);
    if (is_file($path)) {
        unlink($path);
    }
}

<?php

function mulai_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function halaman_dashboard_by_level(string $level): string {
    return match ($level) {
        'admin'    => 'halaman_admin.php',
        'pegawai'  => 'halaman_pegawai.php',
        'pengurus' => 'halaman_pengurus.php',
        default    => 'index.php',
    };
}

function kelas_badge_level(string $level): string {
    return match ($level) {
        'admin'    => 'bg-danger',
        'pegawai'  => 'bg-primary',
        'pengurus' => 'bg-success',
        default    => 'bg-secondary',
    };
}

function wajib_login(array $level_diizinkan = []): void {
    mulai_session();

    if (empty($_SESSION['level']) || empty($_SESSION['username'])) {
        header("Location: index.php?pesan=belum_login");
        exit;
    }

    if (!empty($level_diizinkan) && !in_array($_SESSION['level'], $level_diizinkan, true)) {
        header("Location: " . halaman_dashboard_by_level($_SESSION['level']) . "?pesan=akses_ditolak");
        exit;
    }
}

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

function ambil_semua_jurusan(mysqli $koneksi): array {
    $hasil = [];
    $query = mysqli_query($koneksi, "SELECT id_jurusan, kode_jurusan, nama_jurusan, kuota FROM jurusan ORDER BY id_jurusan ASC");
    while ($row = mysqli_fetch_assoc($query)) {
        $hasil[] = $row;
    }
    return $hasil;
}

function ambil_ringkasan_ppdb(mysqli $koneksi): array {
    $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status_pendaftaran = 'Diterima' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN status_pendaftaran = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN status_pendaftaran = 'Cadangan' THEN 1 ELSE 0 END) AS cadangan,
        SUM(CASE WHEN status_pendaftaran = 'Ditolak' THEN 1 ELSE 0 END) AS ditolak
    FROM calon_siswa"));

    return [
        'total'    => (int)($row['total'] ?? 0),
        'diterima' => (int)($row['diterima'] ?? 0),
        'menunggu' => (int)($row['menunggu'] ?? 0),
        'cadangan' => (int)($row['cadangan'] ?? 0),
        'ditolak'  => (int)($row['ditolak'] ?? 0),
    ];
}

function ambil_rekap_jurusan(mysqli $koneksi): array {
    $hasil = [];
    $query = mysqli_query($koneksi, "SELECT j.kode_jurusan, j.nama_jurusan, j.kuota, COUNT(c.id) AS pendaftar
        FROM jurusan j
        LEFT JOIN calon_siswa c ON j.id_jurusan = c.id_jurusan
        GROUP BY j.id_jurusan
        ORDER BY j.id_jurusan ASC");
    while ($row = mysqli_fetch_assoc($query)) {
        $hasil[] = $row;
    }
    return $hasil;
}

function ambil_daftar_pendaftar(mysqli $koneksi, string $cari = '', string $status_filter = ''): array {
    $sql = "SELECT c.*, j.kode_jurusan, j.nama_jurusan
            FROM calon_siswa c
            JOIN jurusan j ON c.id_jurusan = j.id_jurusan";

    $conditions = [];
    $types = "";
    $params = [];

    if ($cari !== '') {
        $conditions[] = "(c.nama LIKE ? OR c.no_pendaftaran LIKE ? OR c.sekolah_asal LIKE ?)";
        $types .= "sss";
        $like = "%" . $cari . "%";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($status_filter !== '' && in_array($status_filter, daftar_status(), true)) {
        $conditions[] = "c.status_pendaftaran = ?";
        $types .= "s";
        $params[] = $status_filter;
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY c.id ASC";

    $hasil = [];
    if (!empty($params)) {
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($res)) {
            $hasil[] = $row;
        }
        mysqli_stmt_close($stmt);
    } else {
        $res = mysqli_query($koneksi, $sql);
        while ($row = mysqli_fetch_assoc($res)) {
            $hasil[] = $row;
        }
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

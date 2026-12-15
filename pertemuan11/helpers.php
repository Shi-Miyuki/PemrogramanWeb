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

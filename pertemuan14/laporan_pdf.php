<?php
require_once __DIR__ . '/fpdf/fpdf.php';
include_once("koneksi.php");
include_once("helpers.php");

wajib_login(['admin', 'pegawai', 'pengurus']);

$cari          = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$status_filter = isset($_GET['status_filter']) ? trim($_GET['status_filter']) : '';

$pendaftar_list = ambil_daftar_pendaftar($koneksi, $cari, $status_filter);
$ringkasan      = ambil_ringkasan_ppdb($koneksi);
$rekap_jurusan  = ambil_rekap_jurusan($koneksi);

$nama_pencetak  = $_SESSION['nama'] ?? ($_SESSION['username'] ?? '-');
$level_pencetak = strtoupper($_SESSION['level'] ?? '-');
$tanggal_cetak  = date('d-m-Y H:i') . ' WIB';

$info_filter = [];
if ($cari !== '') {
    $info_filter[] = 'Pencarian: "' . $cari . '"';
}
if ($status_filter !== '' && in_array($status_filter, daftar_status(), true)) {
    $info_filter[] = 'Status: ' . $status_filter;
}
$teks_filter = empty($info_filter) ? 'Semua Data Pendaftar' : implode(' | ', $info_filter);

function potong_teks(string $teks, int $maks): string {
    if (strlen($teks) <= $maks) {
        return $teks;
    }
    return substr($teks, 0, $maks - 3) . '...';
}

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->SetMargins(12, 12, 12);
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();

// Header / Kop Laporan
$pdf->SetFont('Arial', 'B', 15);
$pdf->SetTextColor(13, 110, 253);
$pdf->Cell(0, 7, 'LAPORAN PENDAFTARAN SISWA BARU (PPDB)', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(33, 37, 41);
$pdf->Cell(0, 6, 'SMK CODING', 0, 1, 'C');

$pdf->SetDrawColor(13, 110, 253);
$pdf->SetLineWidth(0.6);
$pdf->Line(12, $pdf->GetY() + 2, 285, $pdf->GetY() + 2);
$pdf->Ln(6);

// Info Cetak & Filter
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(160, 5, 'Filter Data: ' . $teks_filter, 0, 0, 'L');
$pdf->Cell(0, 5, 'Tanggal Cetak: ' . $tanggal_cetak, 0, 1, 'R');
$pdf->Cell(160, 5, 'Dicetak Oleh: ' . $nama_pencetak . ' (' . $level_pencetak . ')', 0, 0, 'L');
$pdf->Cell(0, 5, 'Jumlah Baris: ' . count($pendaftar_list) . ' siswa', 0, 1, 'R');
$pdf->Ln(4);

// Ringkasan Statistik
$pdf->SetDrawColor(200, 200, 200);
$pdf->SetLineWidth(0.2);
$pdf->SetFillColor(248, 249, 250);
$pdf->SetFont('Arial', 'B', 9);
$lebar_box = 273 / 5;
$pdf->Cell($lebar_box, 7, 'Total: ' . $ringkasan['total'], 1, 0, 'C', true);
$pdf->Cell($lebar_box, 7, 'Diterima: ' . $ringkasan['diterima'], 1, 0, 'C', true);
$pdf->Cell($lebar_box, 7, 'Menunggu: ' . $ringkasan['menunggu'], 1, 0, 'C', true);
$pdf->Cell($lebar_box, 7, 'Cadangan: ' . $ringkasan['cadangan'], 1, 0, 'C', true);
$pdf->Cell($lebar_box, 7, 'Ditolak: ' . $ringkasan['ditolak'], 1, 1, 'C', true);
$pdf->Ln(5);

// Tabel Daftar Calon Siswa (total lebar = 273 mm)
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 6, 'Daftar Calon Siswa', 0, 1, 'L');

$kolom = [
    ['No', 10, 'C'],
    ['No. Daftar', 32, 'L'],
    ['Nama Lengkap', 52, 'L'],
    ['L/P', 12, 'C'],
    ['Agama', 24, 'L'],
    ['Sekolah Asal', 56, 'L'],
    ['No. HP', 33, 'L'],
    ['Jurusan', 22, 'C'],
    ['Status', 32, 'C'],
];

$pdf->SetFillColor(13, 110, 253);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetDrawColor(173, 181, 189);
$pdf->SetFont('Arial', 'B', 9);
foreach ($kolom as $k) {
    $pdf->Cell($k[1], 7, $k[0], 1, 0, 'C', true);
}
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(33, 37, 41);

if (empty($pendaftar_list)) {
    $pdf->Cell(273, 8, 'Tidak ada data pendaftar yang sesuai.', 1, 1, 'C');
} else {
    $no = 1;
    foreach ($pendaftar_list as $i => $siswa) {
        $fill = ($i % 2 === 1);
        $pdf->SetFillColor(248, 249, 250);
        $jk = ($siswa['jenis_kelamin'] === 'Laki-laki') ? 'L' : 'P';

        $pdf->Cell(10, 7, (string)$no++, 1, 0, 'C', $fill);
        $pdf->Cell(32, 7, potong_teks($siswa['no_pendaftaran'], 18), 1, 0, 'L', $fill);
        $pdf->Cell(52, 7, potong_teks($siswa['nama'], 28), 1, 0, 'L', $fill);
        $pdf->Cell(12, 7, $jk, 1, 0, 'C', $fill);
        $pdf->Cell(24, 7, potong_teks($siswa['agama'], 12), 1, 0, 'L', $fill);
        $pdf->Cell(56, 7, potong_teks($siswa['sekolah_asal'], 30), 1, 0, 'L', $fill);
        $pdf->Cell(33, 7, potong_teks($siswa['no_hp'], 16), 1, 0, 'L', $fill);
        $pdf->Cell(22, 7, potong_teks($siswa['kode_jurusan'], 10), 1, 0, 'C', $fill);
        $pdf->Cell(32, 7, potong_teks($siswa['status_pendaftaran'], 14), 1, 1, 'C', $fill);
    }
}

$pdf->Ln(6);

// Rekap Kuota & Pendaftar per Jurusan
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 6, 'Rekap Kuota & Pendaftar per Jurusan', 0, 1, 'L');

$pdf->SetFillColor(13, 110, 253);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(25, 7, 'Kode', 1, 0, 'C', true);
$pdf->Cell(95, 7, 'Nama Jurusan', 1, 0, 'L', true);
$pdf->Cell(25, 7, 'Kuota', 1, 0, 'C', true);
$pdf->Cell(30, 7, 'Pendaftar', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(33, 37, 41);
foreach ($rekap_jurusan as $j) {
    $pdf->Cell(25, 6, $j['kode_jurusan'], 1, 0, 'C');
    $pdf->Cell(95, 6, potong_teks($j['nama_jurusan'], 50), 1, 0, 'L');
    $pdf->Cell(25, 6, (string)(int)$j['kuota'], 1, 0, 'C');
    $pdf->Cell(30, 6, (string)(int)$j['pendaftar'], 1, 1, 'C');
}

$pdf->Ln(8);

// Tanda Tangan Panitia
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(195, 5, '', 0, 0);
$pdf->Cell(78, 5, 'Mengetahui,', 0, 1, 'C');
$pdf->Cell(195, 5, '', 0, 0);
$pdf->Cell(78, 5, 'Panitia PPDB SMK Coding', 0, 1, 'C');
$pdf->Ln(14);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(195, 5, '', 0, 0);
$pdf->Cell(78, 5, $nama_pencetak, 0, 1, 'C');

$nama_file_pdf = 'laporan_ppdb_smk_coding_' . date('Ymd_His') . '.pdf';
$pdf->Output('D', $nama_file_pdf);
exit;

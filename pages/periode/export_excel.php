<?php
include_once '../../config/database.php';
require '../../vendor/autoload.php'; // pastikan sudah ada PhpSpreadsheet di project kamu

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (!isset($_POST['id_periode'])) {
    die("Periode tidak ditemukan!");
}

$id_periode = $_POST['id_periode'];

// Ambil data hasil
$sql = "
    SELECT s.nama, h.total, h.ranking, p.tahun, p.keterangan
    FROM hasil h
    JOIN siswa s ON s.id_siswa = h.id_siswa
    JOIN peserta_lomba_periode p ON p.id_periode = h.id_periode
    WHERE h.id_periode = '$id_periode'
    ORDER BY h.ranking ASC
";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (empty($data)) {
    die("Tidak ada data untuk diexport.");
}

// Buat file Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$periode_info = $data[0]['tahun'] . ' ' . ($data[0]['keterangan'] ?? '');

// Judul
$sheet->setCellValue('A1', 'Hasil Perhitungan SAW');
$sheet->setCellValue('A2', 'Periode: ' . $periode_info);
$sheet->mergeCells('A1:C1');
$sheet->mergeCells('A2:C2');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A2')->getFont()->setItalic(true);

// Header tabel
$sheet->setCellValue('A4', 'Ranking');
$sheet->setCellValue('B4', 'Nama Siswa');
$sheet->setCellValue('C4', 'Skor SAW');
$sheet->getStyle('A4:C4')->getFont()->setBold(true);

// Isi data
$row = 5;
foreach ($data as $d) {
    $sheet->setCellValue('A' . $row, $d['ranking']);
    $sheet->setCellValue('B' . $row, $d['nama']);
    $sheet->setCellValue('C' . $row, $d['total']);
    $row++;
}

// Atur lebar kolom
foreach (range('A', 'C') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Nama file dinamis
$filename = 'Hasil_SAW_Periode_' . $data[0]['tahun'] . '.xlsx';

// Output ke browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>

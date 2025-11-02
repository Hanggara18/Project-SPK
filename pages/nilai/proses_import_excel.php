<?php
include_once '../../config/database.php';
require __DIR__ . '/../../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;


if ($_FILES['file']['name']) {
    $allowed_extension = array('xlsx');
    $file_array = explode(".", $_FILES['file']['name']);
    $extension = end($file_array);

    if (in_array($extension, $allowed_extension)) {
        $file_name = time() . '.' . $extension;
        move_uploaded_file($_FILES['file']['tmp_name'], $file_name);

        $spreadsheet = IOFactory::load($file_name);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();

        // Lewati baris pertama (header)
        for ($i = 1; $i < count($sheetData); $i++) {
            $id_siswa    = mysqli_real_escape_string($conn, $sheetData[$i][0]);
            $id_kriteria = mysqli_real_escape_string($conn, $sheetData[$i][1]);
            $nilai       = mysqli_real_escape_string($conn, $sheetData[$i][2]);

            if ($id_siswa && $id_kriteria && $nilai !== '') {
                // Cek apakah sudah ada → update, kalau belum → insert
                $cek = mysqli_query($conn, "SELECT * FROM nilai WHERE id_siswa='$id_siswa' AND id_kriteria='$id_kriteria'");
                if (mysqli_num_rows($cek) > 0) {
                    mysqli_query($conn, "UPDATE nilai SET nilai='$nilai' WHERE id_siswa='$id_siswa' AND id_kriteria='$id_kriteria'");
                } else {
                    mysqli_query($conn, "INSERT INTO nilai (id_siswa, id_kriteria, nilai) VALUES ('$id_siswa', '$id_kriteria', '$nilai')");
                }
            }
        }

        unlink($file_name); // hapus file sementara
        header("Location: input_nilai.php?status=sukses");
        exit();
    } else {
        header("Location: input_nilai.php?status=gagal");
        exit();
    }
} else {
    header("Location: input_nilai.php?status=gagal");
    exit();
}

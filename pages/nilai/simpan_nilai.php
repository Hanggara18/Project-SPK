<?php
session_start();
include_once '../../config/database.php';

if (!empty($_POST['nilai'])) {
  foreach ($_POST['nilai'] as $id_siswa => $kriteria_nilai) {
    foreach ($kriteria_nilai as $id_kriteria => $nilai) {
      $cek = mysqli_query($conn, "SELECT * FROM nilai WHERE id_siswa='$id_siswa' AND id_kriteria='$id_kriteria'");
      if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "UPDATE nilai SET nilai='$nilai' WHERE id_siswa='$id_siswa' AND id_kriteria='$id_kriteria'");
      } else {
        mysqli_query($conn, "INSERT INTO nilai (id_siswa, id_kriteria, nilai) VALUES ('$id_siswa','$id_kriteria','$nilai')");
      }
    }
  }
}

header("Location: input_nilai.php?status=sukses");
exit;

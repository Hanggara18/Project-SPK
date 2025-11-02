<?php
session_start();
include_once '../../config/database.php';

if (!empty($_SESSION['selected_siswa'])) {
  $ids = implode(',', array_map('intval', $_SESSION['selected_siswa']));
  mysqli_query($conn, "DELETE FROM nilai WHERE id_siswa IN ($ids)");
}

header("Location: input_nilai.php?status=reset_nilai");
exit;

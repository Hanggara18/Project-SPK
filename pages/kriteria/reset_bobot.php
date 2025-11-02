<?php
include_once '../../config/database.php';

// Update semua bobot jadi 0
$query = "UPDATE kriteria SET bobot = 0";
if (mysqli_query($conn, $query)) {
    header("Location: list_kriteria.php?msg=reset_success");
    exit;
} else {
    die("Gagal reset bobot: " . mysqli_error($conn));
}

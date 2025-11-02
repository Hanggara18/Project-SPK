<?php
$host     = "localhost";   // server database
$user     = "root";        // username MySQL (default: root)
$password = "";            // password MySQL (default kosong)
$db       = "peserta_lomba"; // nama database kamu

// Buat koneksi
$conn = mysqli_connect($host, $user, $password, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>

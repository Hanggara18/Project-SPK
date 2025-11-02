<?php
// pages/proses/simpan_bobot.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_kriteria']) && isset($_POST['bobot'])) {
    $ids = $_POST['id_kriteria'];
    $bobots = $_POST['bobot'];

    for ($i = 0; $i < count($ids); $i++) {
        $id = intval($ids[$i]);
        // pastikan format float (gunakan . sebagai desimal)
        $b = str_replace(',', '.', $bobots[$i]);
        $b = floatval($b);
        $sql = "UPDATE kriteria SET bobot = {$b} WHERE id_kriteria = {$id}";
        mysqli_query($conn, $sql);
    }

    header("Location: ../kriteria/list_kriteria.php?msg=bobot_success");
    exit;
} else {
    die("Akses tidak valid atau data tidak lengkap.");
}

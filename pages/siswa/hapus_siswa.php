<?php 
include_once '../../config/database.php'; 

$id = $_GET['id'];
$query = "DELETE FROM siswa WHERE id_siswa = $id";
mysqli_query($conn, $query);

header("Location: list_siswa.php");
exit;
?>

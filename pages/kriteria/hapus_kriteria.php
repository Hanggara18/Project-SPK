<?php 
include_once '../../config/database.php'; 

$id = $_GET['id'];
$sql = "DELETE FROM kriteria WHERE id_kriteria = $id";
mysqli_query($conn, $sql);

header("Location: list_kriteria.php");
exit;
?>

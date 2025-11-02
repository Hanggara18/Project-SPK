<?php 
include_once '../../includes/header.php'; 
include_once '../../includes/navbar.php'; 
include_once '../../config/database.php'; 

$id = $_GET['id'];
$query = "SELECT * FROM kriteria WHERE id_kriteria = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode  = $_POST['kode_kriteria'];
    $nama  = $_POST['nama_kriteria'];
    $jenis = $_POST['jenis'];

    $sql = "UPDATE kriteria 
            SET kode_kriteria='$kode', nama_kriteria='$nama', jenis='$jenis'
            WHERE id_kriteria=$id";
    mysqli_query($conn, $sql);

    header("Location: list_kriteria.php");
    exit;
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold">Edit Kriteria</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Kode Kriteria</label>
      <input type="text" name="kode_kriteria" class="form-control" value="<?= $row['kode_kriteria']; ?>" required>
    </div>
    <div class="mb-3">
      <label>Nama Kriteria</label>
      <input type="text" name="nama_kriteria" class="form-control" value="<?= $row['nama_kriteria']; ?>" required>
    </div>
    <div class="mb-3">
      <label>Jenis</label>
      <select name="jenis" class="form-control" required>
        <option value="Benefit" <?= $row['jenis']=='Benefit'?'selected':''; ?>>Benefit</option>
        <option value="Cost" <?= $row['jenis']=='Cost'?'selected':''; ?>>Cost</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="list_kriteria.php" class="btn btn-secondary">Batal</a>
  </form>
</main>

<?php include_once '../../includes/footer.php'; ?>

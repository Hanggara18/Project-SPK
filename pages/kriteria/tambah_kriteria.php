<?php 
include_once '../../includes/header.php'; 
include_once '../../includes/navbar.php'; 
include_once '../../config/database.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode  = $_POST['kode_kriteria'];
    $nama  = $_POST['nama_kriteria'];
    $jenis = $_POST['jenis'];

    $sql = "INSERT INTO kriteria (kode_kriteria, nama_kriteria, jenis) 
            VALUES ('$kode', '$nama', '$jenis')";
    mysqli_query($conn, $sql);

    header("Location: list_kriteria.php");
    exit;
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold">Tambah Kriteria</h2>
  <form method="POST">
    <div class="mb-3">
      <label>Kode Kriteria</label>
      <input type="text" name="kode_kriteria" class="form-control" placeholder="C1, C2, ..." required>
    </div>
    <div class="mb-3">
      <label>Nama Kriteria</label>
      <input type="text" name="nama_kriteria" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jenis</label>
      <select name="jenis" class="form-control" required>
        <option value="Benefit">Benefit</option>
        <option value="Cost">Cost</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="list_kriteria.php" class="btn btn-secondary">Batal</a>
  </form>
</main>

<?php include_once '../../includes/footer.php'; ?>

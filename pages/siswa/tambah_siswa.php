<?php 
include_once '../../includes/header.php'; 
include_once '../../includes/navbar.php'; 
include_once '../../config/database.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nis           = $_POST['nis'];
    $nama          = $_POST['nama'];
    $kelas         = $_POST['kelas'];
    $jurusan       = $_POST['jurusan'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tgl_lahir     = $_POST['tgl_lahir'];

    $query = "INSERT INTO siswa (nis, nama, kelas, jurusan, jenis_kelamin, tgl_lahir)
              VALUES ('$nis', '$nama', '$kelas', '$jurusan', '$jenis_kelamin', '$tgl_lahir')";
    mysqli_query($conn, $query);

    header("Location: list_siswa.php");
    exit;
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold">Tambah Siswa</h2>
  <form method="POST">
    <div class="mb-3">
      <label>NIS</label>
      <input type="text" name="nis" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Kelas</label>
      <input type="text" name="kelas" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jurusan</label>
      <input type="text" name="jurusan" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-control">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Tanggal Lahir</label>
      <input type="date" name="tgl_lahir" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="list_siswa.php" class="btn btn-secondary">Batal</a>
  </form>
</main>

<?php include_once '../../includes/footer.php'; ?>

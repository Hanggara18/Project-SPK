<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ambil header & navbar
include_once '../../includes/header.php'; 
include_once '../../includes/navbar.php'; 
include_once '../../config/database.php'; 

// Query data siswa dari tabel "siswa"
$query = "SELECT * FROM siswa ORDER BY id_siswa DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
  die("Query error: " . mysqli_error($conn));
}
?>

<!-- Konten utama -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h2 class="fw-bold">Daftar Siswa</h2>
    <a href="tambah_siswa.php" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Siswa
    </a>
  </div>

  <!-- Tabel siswa -->
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-secondary">
        <tr>
          <th>No</th>
          <th>NIS</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Jurusan</th>
          <th>Jenis Kelamin</th>
          <th>Tanggal Lahir</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nis']); ?></td>
          <td><?= htmlspecialchars($row['nama']); ?></td>
          <td><?= htmlspecialchars($row['kelas']); ?></td>
          <td><?= htmlspecialchars($row['jurusan']); ?></td>
          <td><?= ($row['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?></td>
          <td><?= htmlspecialchars($row['tgl_lahir']); ?></td>
          <td>
            <a href="edit_siswa.php?id=<?= $row['id_siswa']; ?>" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-pencil"></i>
            </a>
            <a href="hapus_siswa.php?id=<?= $row['id_siswa']; ?>" 
               class="btn btn-sm btn-outline-danger" 
               onclick="return confirm('Yakin hapus siswa ini?');">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include_once '../../includes/footer.php'; ?>

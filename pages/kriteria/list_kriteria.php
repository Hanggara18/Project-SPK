<?php 
include_once '../../includes/header.php'; 
include_once '../../includes/navbar.php'; 
include_once '../../config/database.php'; 

$query = "SELECT * FROM kriteria ORDER BY id_kriteria ASC";
$result = mysqli_query($conn, $query);
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold mb-0">Daftar Kriteria</h2>

  <div class="d-flex gap-2">
    <a href="tambah_kriteria.php" class="btn btn-primary d-flex align-items-center">
      <i class="bi bi-plus-circle me-2"></i> Tambah Kriteria
    </a>
    <a href="reset_bobot.php" class="btn btn-warning d-flex align-items-center"
       onclick="return confirm('Yakin reset semua bobot ke 0?');">
      <i class="bi bi-arrow-counterclockwise me-2"></i> Reset Bobot
    </a>
  </div>
</div>

  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-secondary">
        <tr>
          <th>No</th>
          <th>Kode</th>
          <th>Nama Kriteria</th>
          <th>Jenis</th>
          <th>Bobot (AHP)</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['kode_kriteria']); ?></td>
          <td><?= htmlspecialchars($row['nama_kriteria']); ?></td>
          <td><?= htmlspecialchars($row['jenis']); ?></td>
          <td><?= $row['bobot'] > 0 ? $row['bobot'] : '<em>Belum dihitung</em>'; ?></td>
          <td>
            <a href="edit_kriteria.php?id=<?= $row['id_kriteria']; ?>" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-pencil"></i>
            </a>
            <a href="hapus_kriteria.php?id=<?= $row['id_kriteria']; ?>" 
               class="btn btn-sm btn-outline-danger" 
               onclick="return confirm('Yakin hapus kriteria ini?');">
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

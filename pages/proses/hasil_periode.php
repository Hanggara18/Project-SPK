<?php
include_once '../../includes/header.php';
include_once '../../includes/navbar.php';
include_once '../../config/database.php';

$id = $_GET['id'];
$q = mysqli_query($conn, "
  SELECT s.nama, h.total, h.ranking
  FROM hasil h
  JOIN siswa s ON s.id_siswa = h.id_siswa
  WHERE h.id_periode = '$id'
  ORDER BY h.ranking ASC
");

$periode = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM periode WHERE id_periode = '$id'"));
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold mb-3 border-bottom">
    Hasil SAW Periode <?= htmlspecialchars($periode['tahun']); ?>
  </h2>

  <a href="export_excel.php?id=<?= $id; ?>" class="btn btn-success mb-3">
    <i class="bi bi-file-earmark-excel"></i> Export ke Excel
  </a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark text-center">
      <tr>
        <th>Ranking</th>
        <th>Nama Siswa</th>
        <th>Nilai Akhir</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td><?= $r['ranking']; ?></td>
        <td><?= htmlspecialchars($r['nama']); ?></td>
        <td><?= number_format($r['total'], 4); ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>

<?php include_once '../../includes/footer.php'; ?>

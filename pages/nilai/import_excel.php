<?php
include_once '../../includes/header.php';
include_once '../../includes/navbar.php';

$selected = $_GET['selected_siswa'] ?? '';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold mb-3">Import Nilai dari Excel</h2>

  <form action="proses_import_excel.php" method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="file" class="form-label">Pilih File Excel (.xlsx)</label>
      <input type="file" name="file" id="file" class="form-control" accept=".xlsx" required>
    </div>
    <input type="hidden" name="selected_siswa" value="<?= htmlspecialchars($selected); ?>">
    <button type="submit" class="btn btn-success">
      <i class="bi bi-upload"></i> Upload & Import
    </button>
    <a href="input_nilai.php?status=import&selected_siswa=<?= urlencode($selected); ?>" class="btn btn-secondary">
      Kembali
    </a>
  </form>

  <div class="mt-4">
    <p><strong>Catatan format Excel:</strong></p>
    <ul>
      <li>Kolom 1: <code>id_siswa</code></li>
      <li>Kolom 2: <code>id_kriteria</code></li>
      <li>Kolom 3: <code>nilai</code></li>
    </ul>
    <a href="template_import.xlsx" class="btn btn-link">📥 Download Template Excel</a>
  </div>
</main>

<?php include_once '../../includes/footer.php'; ?>

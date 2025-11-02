<?php
include_once '../../includes/header.php';
include_once '../../includes/navbar.php';
include_once '../../config/database.php';

$message = '';
$alert_type = '';

// Tambah periode
if (isset($_POST['tambah_periode'])) {
  $tahun = trim($_POST['tahun']);
  $keterangan = trim($_POST['keterangan']);

  if (!empty($tahun)) {
    $cek = mysqli_query($conn, "SELECT * FROM peserta_lomba_periode WHERE tahun='$tahun'");
    if (mysqli_num_rows($cek) > 0) {
      $message = "⚠️ Periode tahun $tahun sudah ada!";
      $alert_type = 'warning';
    } else {
      mysqli_query($conn, "INSERT INTO peserta_lomba_periode (tahun, keterangan) VALUES ('$tahun', '$keterangan')");
      $message = "✅ Periode tahun $tahun berhasil ditambahkan!";
      $alert_type = 'success';
    }
  } else {
    $message = "❌ Tahun tidak boleh kosong!";
    $alert_type = 'danger';
  }
}

// Ambil semua periode
$periode_q = mysqli_query($conn, "SELECT * FROM peserta_lomba_periode ORDER BY tahun DESC");
$periode_list = mysqli_fetch_all($periode_q, MYSQLI_ASSOC);

// Periode yang dipilih
$selected_periode = $_POST['id_periode'] ?? null;
$hasil_data = [];

if ($selected_periode) {
  $sql = "
    SELECT s.nama, h.total, h.ranking
    FROM hasil h
    JOIN siswa s ON s.id_siswa = h.id_siswa
    WHERE h.id_periode = '$selected_periode'
    ORDER BY h.ranking ASC
  ";
  $hasil_q = mysqli_query($conn, $sql);
  $hasil_data = mysqli_fetch_all($hasil_q, MYSQLI_ASSOC);
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold mb-3">Daftar Periode</h2>

  <!-- 🔔 Alert pesan -->
  <?php if (!empty($message)): ?>
  <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
    <div id="liveToast" class="toast align-items-center text-white bg-<?= $alert_type ?> border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          <?= htmlspecialchars($message) ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <script>
    const toastEl = document.getElementById('liveToast');
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
  </script>
<?php endif; ?>


  <!-- 🔹 Form tambah periode -->
  <form method="post" class="d-flex align-items-center gap-2 mb-4">
    <input type="number" name="tahun" class="form-control w-auto" placeholder="Tahun" required>
    <input type="text" name="keterangan" class="form-control w-50" placeholder="Keterangan (opsional)">
    <button type="submit" name="tambah_periode" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Periode
    </button>
  </form>

  <!-- 🔹 Form pilih & tampilkan hasil periode -->
  <form method="post" class="d-flex align-items-center gap-2 mb-3">
    <select name="id_periode" class="form-select w-auto" required>
      <option value="">-- Pilih Periode --</option>
      <?php foreach ($periode_list as $p): ?>
        <option value="<?= $p['id_periode']; ?>" <?= ($p['id_periode'] == $selected_periode) ? 'selected' : ''; ?>>
          <?= $p['tahun']; ?> <?= $p['keterangan'] ? '('.$p['keterangan'].')' : ''; ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-success">
      <i class="bi bi-eye"></i> Tampilkan Data
    </button>
  </form>

  <!-- 🔹 Tabel semua periode -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-dark text-white">Daftar Semua Periode</div>
    <div class="card-body p-0">
      <table class="table table-bordered mb-0">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Tahun</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($periode_list)): ?>
            <tr><td colspan="3" class="text-center">Belum ada periode</td></tr>
          <?php else:
            $no = 1;
            foreach ($periode_list as $p): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $p['tahun']; ?></td>
                <td><?= $p['keterangan']; ?></td>
              </tr>
            <?php endforeach;
          endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- 🔹 Tabel hasil periode terpilih -->
  <?php if ($selected_periode): ?>
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white">
        Hasil Perhitungan SAW - Periode 
        <strong>
          <?= array_column($periode_list, 'tahun', 'id_periode')[$selected_periode]; ?>
        </strong>
      </div>
      <div class="card-body table-responsive">
            <?php if (empty($hasil_data)): ?>
        <div class="alert alert-info mb-0">Belum ada hasil tersimpan untuk periode ini.</div>
      <?php else: ?>
        <table class="table table-bordered">
          <thead class="table-dark">
            <tr>
              <th>Ranking</th>
              <th>Nama Siswa</th>
              <th>Skor SAW</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($hasil_data as $h): ?>
              <tr>
                <td><?= $h['ranking']; ?></td>
                <td><?= $h['nama']; ?></td>
                <td><?= $h['total']; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <!-- 🔹 Tombol Export ke Excel -->
        <form action="export_excel.php" method="POST" class="mt-3">
          <input type="hidden" name="id_periode" value="<?= $selected_periode; ?>">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Export ke Excel
          </button>
        </form>
        <?php endif; ?>
      </div>
    </div>

    
  <?php endif; ?>

  
</main>

<?php include_once '../../includes/footer.php'; ?>

<?php
session_start();
include_once '../../includes/header.php';
include_once '../../includes/navbar.php';
include_once '../../config/database.php';

// Ambil semua data siswa dan kriteria
$sql_siswa = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama ASC");
$siswa_all = mysqli_fetch_all($sql_siswa, MYSQLI_ASSOC);

$sql_kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
$kriteria = mysqli_fetch_all($sql_kriteria, MYSQLI_ASSOC);

// 🔹 Cek apakah user memilih siswa baru
if (!empty($_POST['id_siswa'])) {
  $_SESSION['selected_siswa'] = $_POST['id_siswa'];
}

// 🔹 Ambil siswa terpilih dari session
$selected_siswa = $_SESSION['selected_siswa'] ?? [];

// 🔹 Ambil notifikasi status (sukses, reset, dsb)
$status = $_GET['status'] ?? '';

// 🔹 Ambil nilai yang sudah ada di database
$nilai_data = [];
if (!empty($selected_siswa)) {
  $ids = implode(',', array_map('intval', $selected_siswa));
  $sql_nilai = mysqli_query($conn, "SELECT * FROM nilai WHERE id_siswa IN ($ids)");
  while ($row = mysqli_fetch_assoc($sql_nilai)) {
    $nilai_data[$row['id_siswa']][$row['id_kriteria']] = $row['nilai'];
  }
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <div class="d-flex justify-content-between align-items-center mb-3 border-bottom">
    <h2 class="fw-bold">Input Nilai Siswa per Kriteria</h2>
  </div>

  <!-- 🔔 Notifikasi -->
  <?php if ($status): ?>
    <div class="alert alert-<?= 
      ($status == 'reset_siswa' ? 'warning' : 
      ($status == 'reset_nilai' ? 'danger' : 
      ($status == 'import' ? 'info' : 'success'))) 
    ?> alert-dismissible fade show" role="alert">
      <?php
        if ($status == 'reset_siswa') echo "✅ Pilihan siswa berhasil direset.";
        elseif ($status == 'reset_nilai') echo "🧹 Nilai berhasil direset.";
        elseif ($status == 'import') echo "📊 Data dari Excel berhasil diimpor!";
        else echo "✅ Nilai berhasil disimpan.";
      ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Step 1: Pilih siswa -->
  <form action="" method="post" class="mb-4">
    <h5 class="fw-semibold mb-2">1️⃣ Pilih Siswa</h5>
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th>Pilih</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($siswa_all as $s): ?>
            <tr>
              <td class="text-center">
                <input type="checkbox" name="id_siswa[]" value="<?= $s['id_siswa']; ?>"
                  <?= in_array($s['id_siswa'], $selected_siswa) ? 'checked' : ''; ?>>
              </td>
              <td><?= htmlspecialchars($s['nis']); ?></td>
              <td><?= htmlspecialchars($s['nama']); ?></td>
              <td><?= htmlspecialchars($s['kelas']); ?></td>
              <td><?= htmlspecialchars($s['jurusan']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <button type="submit" class="btn btn-primary mt-2">
      <i class="bi bi-arrow-down-circle"></i> Tampilkan Form Nilai
    </button>
  </form>

  <!-- Step 2: Form nilai -->
  <?php if (!empty($selected_siswa)): ?>
    <hr>
    <h5 class="fw-semibold mb-2">2️⃣ Input Nilai Siswa Terpilih</h5>

    <form action="simpan_nilai.php" method="post">
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>Nama Siswa</th>
              <?php foreach ($kriteria as $k): ?>
                <th><?= htmlspecialchars($k['nama_kriteria']); ?><br>(<?= htmlspecialchars($k['kode_kriteria']); ?>)</th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php
            $ids = implode(",", array_map('intval', $selected_siswa));
            $sql_siswa_terpilih = mysqli_query($conn, "SELECT * FROM siswa WHERE id_siswa IN ($ids)");
            $siswa_terpilih = mysqli_fetch_all($sql_siswa_terpilih, MYSQLI_ASSOC);

            foreach ($siswa_terpilih as $s): ?>
              <tr>
                <td><?= htmlspecialchars($s['nama']); ?></td>
                <?php foreach ($kriteria as $k): 
                  $val = $nilai_data[$s['id_siswa']][$k['id_kriteria']] ?? ''; ?>
                  <td>
                    <input type="number"
                      name="nilai[<?= $s['id_siswa']; ?>][<?= $k['id_kriteria']; ?>]"
                      class="form-control"
                      step="0.01" min="0" max="100"
                      placeholder="0-100"
                      value="<?= htmlspecialchars($val); ?>">
                  </td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-success">
          <i class="bi bi-save"></i> Simpan Nilai
        </button>

        <button type="button" class="btn btn-warning" id="btnResetSiswa">
          <i class="bi bi-arrow-clockwise"></i> Reset Siswa
        </button>

        <button type="button" class="btn btn-danger" id="btnResetNilai">
          <i class="bi bi-trash"></i> Reset Nilai
        </button>

        <a href="import_excel.php" class="btn btn-info text-white">
          <i class="bi bi-file-earmark-excel"></i> Import Excel
        </a>
      </div>
    </form>
  <?php endif; ?>
</main>

<script>
document.getElementById('btnResetSiswa')?.addEventListener('click', function() {
  if (confirm('Apakah Anda yakin ingin mereset pilihan siswa?')) {
    window.location.href = 'reset_siswa.php';
  }
});

document.getElementById('btnResetNilai')?.addEventListener('click', function() {
  if (confirm('Apakah Anda yakin ingin menghapus semua nilai siswa terpilih?')) {
    window.location.href = 'reset_nilai.php';
  }
});
</script>

<?php include_once '../../includes/footer.php'; ?>

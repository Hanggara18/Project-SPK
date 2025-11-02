<?php
include_once '../../includes/header.php'; 
include_once '../../includes/navbar.php'; 
include_once '../../config/database.php'; 

$message = isset($_GET['message']) ? $_GET['message'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : 'info';

// --- Step 1: Ambil data kriteria ---
$sql_kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
$kriteria = mysqli_fetch_all($sql_kriteria, MYSQLI_ASSOC);

// --- Step 2: Ambil data siswa ---
$sql_siswa = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama ASC");
$siswa = mysqli_fetch_all($sql_siswa, MYSQLI_ASSOC);

// --- Step 3: Ambil nilai alternatif ---
$nilai_data = [];
$sql_nilai = mysqli_query($conn, "SELECT * FROM nilai");
while ($row = mysqli_fetch_assoc($sql_nilai)) {
    $nilai_data[$row['id_siswa']][$row['id_kriteria']] = $row['nilai'];
}

// Flag untuk cek apakah tombol ditekan
$show_hitung = isset($_POST['hitung_saw']);

$normalisasi = [];
$perkalian = [];
$hasil = [];
$valid_data = !empty($nilai_data) && !empty($kriteria);

// --- Step 4: Jika tombol hitung ditekan dan data valid ---
if ($show_hitung && $valid_data) {
    foreach ($kriteria as $k) {
        $idk = $k['id_kriteria'];
        $jenis = $k['jenis'];

        // ambil semua nilai untuk kriteria ini
        $kolom = [];
        foreach ($siswa as $s) {
            $ids = $s['id_siswa'];
            $kolom[] = $nilai_data[$ids][$idk] ?? 0;
        }

        $max = max($kolom);
        $min = min($kolom);

        foreach ($siswa as $s) {
            $ids = $s['id_siswa'];
            $xij = $nilai_data[$ids][$idk] ?? 0;

            // Normalisasi
            if ($jenis == 'Benefit') {
                $rij = ($max > 0) ? $xij / $max : 0;
            } else { // Cost
                $rij = ($xij > 0) ? $min / $xij : 0;
            }

            $rij = round($rij, 4); // pembulatan biar sama dengan excel
            $normalisasi[$ids][$idk] = $rij;

            // Perkalian bobot × normalisasi
            $bobot = $k['bobot'];
            $perkalian[$ids][$idk] = round($bobot * $rij, 4);
        }
    }

    // Hitung skor akhir
    foreach ($siswa as $s) {
        $ids = $s['id_siswa'];
        $total = 0;
        foreach ($kriteria as $k) {
            $idk = $k['id_kriteria'];
            $total += $perkalian[$ids][$idk] ?? 0;
        }
        $hasil[$ids] = round($total, 4);
    }

    // Urutkan hasil ranking
    arsort($hasil);
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold mb-3">Perhitungan SAW</h2>

  <!-- Tombol Hitung -->
  <form method="post">
    <button type="submit" name="hitung_saw" class="btn btn-primary mb-2">
      <i class="bi bi-calculator"></i> Hitung SAW
    </button>
  </form>

  <?php if ($show_hitung && !$valid_data): ?>
    <div class="alert alert-danger small">
      ⚠️ Nilai siswa atau bobot AHP belum ada. Silakan input nilai siswa & hitung bobot AHP terlebih dahulu.
    </div>
  <?php endif; ?>

  <?php if ($show_hitung && $valid_data): ?>
  <!-- Daftar Kriteria -->
  <div class="card mb-3">
    <div class="card-header bg-primary text-white">Daftar Kriteria + Bobot</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Kode</th>
            <th>Nama Kriteria</th>
            <th>Jenis</th>
            <th>Bobot AHP</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($kriteria as $k): ?>
          <tr>
            <td><?= $k['kode_kriteria']; ?></td>
            <td><?= $k['nama_kriteria']; ?></td>
            <td><?= $k['jenis']; ?></td>
            <td><?= round($k['bobot'], 4); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Nilai Alternatif -->
  <div class="card mb-3">
    <div class="card-header bg-secondary text-white">Nilai Alternatif</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>Nama Siswa</th>
            <?php foreach ($kriteria as $k): ?>
              <th><?= $k['kode_kriteria']; ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($siswa as $s): ?>
          <tr>
            <td><?= $s['nama']; ?></td>
            <?php foreach ($kriteria as $k): ?>
              <td><?= $nilai_data[$s['id_siswa']][$k['id_kriteria']] ?? '-'; ?></td>
            <?php endforeach; ?>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Normalisasi -->
  <div class="card mb-3">
    <div class="card-header bg-info text-white">Normalisasi</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>Nama Siswa</th>
            <?php foreach ($kriteria as $k): ?>
              <th><?= $k['kode_kriteria']; ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($siswa as $s): ?>
          <tr>
            <td><?= $s['nama']; ?></td>
            <?php foreach ($kriteria as $k): ?>
              <td><?= $normalisasi[$s['id_siswa']][$k['id_kriteria']] ?? 0; ?></td>
            <?php endforeach; ?>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Perkalian Bobot -->
  <div class="card mb-3">
    <div class="card-header bg-warning text-dark">Perkalian Bobot × Normalisasi</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>Nama Siswa</th>
            <?php foreach ($kriteria as $k): ?>
              <th><?= $k['kode_kriteria']; ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($siswa as $s): ?>
          <tr>
            <td><?= $s['nama']; ?></td>
            <?php foreach ($kriteria as $k): ?>
              <td><?= $perkalian[$s['id_siswa']][$k['id_kriteria']] ?? 0; ?></td>
            <?php endforeach; ?>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Hasil Akhir -->
  <div class="card mb-3">
    <div class="card-header bg-success text-white">Hasil Akhir SAW</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>Ranking</th>
            <th>Nama Siswa</th>
            <th>Skor SAW</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $rank = 1;
          foreach ($hasil as $ids => $skor): 
            $nama = array_column($siswa, 'nama', 'id_siswa')[$ids];
          ?>
          <tr>
            <td><?= $rank++; ?></td>
            <td><?= $nama; ?></td>
            <td><?= $skor; ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

 <!-- 🔹 Tombol aksi setelah perhitungan -->
<div class="d-flex align-items-center gap-2 mt-4">

<?php 
// ambil daftar periode dari database
$periode_q = mysqli_query($conn, "SELECT * FROM peserta_lomba_periode ORDER BY tahun DESC");
$periode_list = mysqli_fetch_all($periode_q, MYSQLI_ASSOC);
?>

<!-- Simpan ke sistem -->
<form action="simpan_hasil.php" method="POST" class="d-flex align-items-center gap-2">
  <select name="id_periode" class="form-select w-auto" required>
    <option value="">-- Pilih Periode --</option>
    <?php foreach ($periode_list as $p): ?>
      <option value="<?= $p['id_periode']; ?>">
        <?= $p['tahun']; ?> <?= $p['keterangan'] ? '('.$p['keterangan'].')' : ''; ?>
      </option>
    <?php endforeach; ?>
  </select>

  <?php foreach ($hasil as $id_siswa => $skor): ?>
    <input type="hidden" name="hasil[<?= $id_siswa; ?>]" value="<?= $skor; ?>">
  <?php endforeach; ?>

  <button type="submit" name="simpan_hasil" class="btn btn-success">
    <i class="bi bi-save"></i> Simpan ke Sistem
  </button>
</form>

  <?php endif; ?>

</main>
<!-- 🔔 Toast Notification Bootstrap -->
<?php if (!empty($message)): ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
  <div id="liveToast" class="toast align-items-center text-white bg-<?= htmlspecialchars($type) ?> border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <?= htmlspecialchars($message) ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const toastEl = document.getElementById('liveToast');
    if (toastEl) {
      const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
      toast.show();
    }
  });
</script>
<?php endif; ?>

<?php include_once '../../includes/footer.php'; ?>

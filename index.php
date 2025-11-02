<?php 
include 'includes/header.php'; 
include 'includes/navbar.php';  
include 'config/database.php'; // koneksi database
?>

<?php
// Hitung jumlah siswa (alternatif)
$querySiswa = $conn->query("SELECT COUNT(*) as total FROM siswa");
$totalSiswa = $querySiswa->fetch_assoc()['total'];

// Hitung jumlah kriteria
$queryKriteria = $conn->query("SELECT COUNT(*) as total FROM kriteria");
$totalKriteria = $queryKriteria->fetch_assoc()['total'];

// Metode yang digunakan
$metode = "AHP & SAW";
?>

<!-- Main Content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 mb-3">
    <h2 class="fw-bold">Dashboard SPK Lomba LCC</h2>
  </div>

  <!-- Statistik Widget -->
  <div class="row g-3 mb-4">
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm text-center p-3">
        <i class="bi bi-people fs-1 text-primary"></i>
        <h5 class="mt-2">Jumlah Alternatif</h5>
        <h3 class="fw-bold text-dark"><?= $totalSiswa; ?></h3>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm text-center p-3">
        <i class="bi bi-list-check fs-1 text-success"></i>
        <h5 class="mt-2">Jumlah Kriteria</h5>
        <h3 class="fw-bold text-dark"><?= $totalKriteria; ?></h3>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm text-center p-3">
        <i class="bi bi-cpu fs-1 text-warning"></i>
        <h5 class="mt-2">Metode Digunakan</h5>
        <h3 class="fw-bold text-dark">AHP & SAW</h3>
      </div>
    </div>
  </div>

  <!-- Quick Access -->
  <h4 class="fw-bold mb-3">Quick Access</h4>
  <div class="row g-3 quick-access justify-content-center">
    <div class="col-md-2 col-sm-4">
      <div class="card quick-card text-center">
        <i class="bi bi-people text-primary fs-2"></i>
        <p>Peserta</p>
        <a href="pages/siswa/list_siswa.php" class="stretched-link"></a>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card quick-card text-center">
        <i class="bi bi-list-check text-success fs-2"></i>
        <p>Kriteria</p>
        <a href="pages/kriteria/list_kriteria.php" class="stretched-link"></a>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card quick-card text-center">
        <i class="bi bi-pencil-square text-warning fs-2"></i>
        <p>Nilai</p>
        <a href="pages/nilai/input_nilai.php" class="stretched-link"></a>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card quick-card text-center">
        <i class="bi bi-diagram-3 text-info fs-2"></i>
        <p>Perhitungan AHP</p>
        <a href="pages/perbandingan/input_perbandingan.php" class="stretched-link"></a>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card quick-card text-center">
        <i class="bi bi-graph-up text-danger fs-2"></i>
        <p>Perhitungan SAW</p>
        <a href="pages/proses/saw.php" class="stretched-link"></a>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>

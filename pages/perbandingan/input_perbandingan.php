<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../../includes/header.php';
include_once '../../includes/navbar.php';
include_once '../../config/database.php';


// Ambil semua kriteria
$query = "SELECT * FROM kriteria";
$result = mysqli_query($conn, $query);
$kriteria = [];
while ($row = mysqli_fetch_assoc($result)) {
    $kriteria[] = $row;
}
?>

<style>
  .table th,
  .table td {
    text-align: center;
    vertical-align: middle;
    min-width: 140px; /* atur sesuai kebutuhan */
  }
</style>


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <h2 class="fw-bold mb-3">Input Perbandingan Kriteria</h2>

  <form action="../proses/ahp.php" method="POST">
    <table class="table table-bordered text-center">
      <thead>
        <tr>
          <th>Kriteria</th>
          <?php foreach ($kriteria as $k) : ?>
            <th><?= $k['kode_kriteria']; ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kriteria as $i => $k1) : ?>
          <tr>
            <th><?= $k1['kode_kriteria']; ?></th>
            <?php foreach ($kriteria as $j => $k2) : ?>
              <td>
                <?php if ($i == $j): ?>
                  1
                  <?php elseif ($i < $j): ?>
                    <select name="nilai[<?= $i ?>][<?= $j ?>]" class="form-select form-select-sm w-100" required>   
                        <option value="">Pilih</option>
                        <option value="1">1 - Sama penting</option>
                        <option value="2">2 - Mendekati sedikit lebih penting</option>
                        <option value="3">3 - Sedikit lebih penting</option>
                        <option value="4">4</option>
                        <option value="5">5 - Lebih penting</option>
                        <option value="6">6</option>
                        <option value="7">7 - Sangat lebih penting</option>
                        <option value="8">8</option>
                        <option value="9">9 - Mutlak lebih penting</option>
                        <option value="0.5">1/2</option>
                        <option value="0.3333">1/3</option>
                        <option value="0.25">1/4</option>
                        <option value="0.2">1/5</option>
                        <option value="0.1667">1/6</option>
                        <option value="0.1429">1/7</option>
                        <option value="0.125">1/8</option>
                        <option value="0.1111">1/9</option>
                    </select>
                <?php elseif ($i < $j): ?>
                  <input type="number" step="0.01" min="0.1111" max="9" 
                         name="nilai[<?= $i ?>][<?= $j ?>]" class="form-control form-control-sm" required>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <button type="submit" class="btn btn-primary">Hitung AHP</button>
  </form>
</main>

<?php include_once '../../includes/footer.php'; ?>

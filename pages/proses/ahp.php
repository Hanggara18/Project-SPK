<?php
// pages/proses/ahp.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../../includes/header.php';
include_once '../../includes/navbar.php';
include_once '../../config/database.php';

// Ambil daftar kriteria
$qk = "SELECT * FROM kriteria ORDER BY id_kriteria ASC";
$resk = mysqli_query($conn, $qk);
$kriteria = [];
while ($r = mysqli_fetch_assoc($resk)) {
    $kriteria[] = $r;
}

$n = count($kriteria);
$hasil_bobot = []; // pastikan selalu terdefinisi

// fungsi bantu parse input (menerima '1/5' atau '0.2' atau '3')
function parseInputValue($val) {
    $val = trim($val);
    if ($val === '') return null;
    if (strpos($val, '/') !== false) {
        $parts = explode('/', $val, 2);
        $num = floatval($parts[0]);
        $den = floatval($parts[1]) ?: 1;
        if ($den == 0) return null;
        return $num / $den;
    }
    // replace comma with dot, then float
    $val = str_replace(',', '.', $val);
    return floatval($val);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nilai']) && $n > 0) {
    $post = $_POST['nilai'];

    // buat matriks nxn dan inisialisasi 1
    $A = array_fill(0, $n, null);
    for ($i = 0; $i < $n; $i++) {
        $A[$i] = array_fill(0, $n, 1.0);
    }

    // isi segitiga atas berdasarkan input, dan sisanya reciprocal
    for ($i = 0; $i < $n; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            $raw = null;
            if (isset($post[$i][$j])) $raw = $post[$i][$j];
            $v = parseInputValue($raw);
            if ($v === null || $v <= 0) {
                // default 1 jika tidak ada / invalid
                $v = 1.0;
            }
            $A[$i][$j] = $v;
            // hindari div by zero
            $A[$j][$i] = $v == 0 ? 1.0 : 1.0 / $v;
        }
    }

    // jumlah per kolom
    $colSum = array_fill(0, $n, 0.0);
    for ($j = 0; $j < $n; $j++) {
        for ($i = 0; $i < $n; $i++) {
            $colSum[$j] += $A[$i][$j];
        }
    }

    // normalisasi + hitung prioritas (rata-rata baris normalisasi)
    $priority = array_fill(0, $n, 0.0);
    for ($i = 0; $i < $n; $i++) {
        $rowSum = 0.0;
        for ($j = 0; $j < $n; $j++) {
            // lindungi pembagian 0
            $norm = ($colSum[$j] == 0) ? 0 : ($A[$i][$j] / $colSum[$j]);
            $rowSum += $norm;
        }
        $priority[$i] = ($n == 0) ? 0 : ($rowSum / $n);
    }

    // hitung lambda max
    $lambdaSum = 0.0;
    for ($i = 0; $i < $n; $i++) {
        $Aw_i = 0.0;
        for ($j = 0; $j < $n; $j++) {
            $Aw_i += $A[$i][$j] * $priority[$j];
        }
        // lindungi pembagian 0
        if ($priority[$i] != 0) {
            $lambdaSum += ($Aw_i / $priority[$i]);
        }
    }
    $lambdaMax = ($n > 0) ? ($lambdaSum / $n) : 0;

    // CI & CR (gunakan table RI)
    $CI = ($n > 1) ? (($lambdaMax - $n) / ($n - 1)) : 0;

    // Random Index (RI) berdasarkan n (index = n)
    // Nilai RI umum (n=1..10). Jika n di luar ini, CR tidak dihitung.
    $RI = [
        0 => 0.0,  // for n=0 (unused)
        1 => 0.0,
        2 => 0.0,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49
    ];
    $CR = null;
    if (isset($RI[$n]) && $RI[$n] != 0) {
        $CR = $CI / $RI[$n];
    } else {
        // n <= 2 => konsisten; n > 10 => RI tidak tersedia di array, beri null
        $CR = ($n <= 2) ? 0.0 : null;
    }

    // siapkan hasil untuk tampilan dan untuk disimpan
    for ($i = 0; $i < $n; $i++) {
        $hasil_bobot[] = [
            'id_kriteria'   => $kriteria[$i]['id_kriteria'],
            'kode_kriteria' => $kriteria[$i]['kode_kriteria'],
            'nama_kriteria' => $kriteria[$i]['nama_kriteria'],
            'jenis'         => $kriteria[$i]['jenis'],
            'bobot'         => $priority[$i],
        ];
    }

    // (opsional) Kita bisa menyimpan matriks perbandingan ke DB di sini, 
    // atau menyimpannya jika ingin menampilkan kembali next time.
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
  <div class="d-flex justify-content-between align-items-center mb-3 border-bottom">
    <h2 class="fw-bold">Hasil Perhitungan AHP</h2>
  </div>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($hasil_bobot)) : ?>

  <div class="alert alert-success">
    <i class="bi bi-check-circle"></i>
    Perhitungan AHP berhasil dilakukan. Silakan klik tombol <strong>Masukkan Bobot</strong> untuk menyimpan hasil ke database.
  </div>

  <div class="table-responsive mb-3">
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-secondary">
        <tr>
          <th>Kode</th>
          <th>Nama Kriteria</th>
          <th>Jenis</th>
          <th>Bobot (Prioritas)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($hasil_bobot as $hb) : ?>
        <tr>
          <td><?= htmlspecialchars($hb['kode_kriteria']); ?></td>
          <td class="text-start"><?= htmlspecialchars($hb['nama_kriteria']); ?></td>
          <td><?= htmlspecialchars($hb['jenis']); ?></td>
          <td><strong><?= number_format($hb['bobot'], 4); ?></strong></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="mb-3">
    <p><strong>λmax:</strong> <?= number_format($lambdaMax, 4); ?></p>
    <p><strong>CI:</strong> <?= number_format($CI, 4); ?></p>
    <p><strong>CR:</strong> 
      <?= $CR === null ? '<em>Tidak tersedia (n > 10)</em>' : number_format($CR, 4); ?> 
      <?= ($CR !== null && $CR < 0.1) ? '<span class="text-success"> — Konsisten</span>' : (($CR !== null) ? '<span class="text-danger"> — Tidak Konsisten</span>' : ''); ?>
    </p>
  </div>

  <form action="simpan_bobot.php" method="post" class="d-inline">
    <?php foreach ($hasil_bobot as $hb) : ?>
      <input type="hidden" name="id_kriteria[]" value="<?= intval($hb['id_kriteria']); ?>">
      <input type="hidden" name="bobot[]" value="<?= htmlspecialchars($hb['bobot']); ?>">
    <?php endforeach; ?>
    <button type="submit" class="btn btn-success me-2">
      <i class="bi bi-download"></i> Masukkan Bobot
    </button>
  </form>

  <!-- Tombol kembali hanya link, tidak menyimpan -->
  <a href="../perbandingan/input_perbandingan.php" 
     class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali ke Input Perbandingan
  </a>

<?php else: ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle"></i> Perhitungan tidak konsisten (CR ≥ 0.1).  
    Silakan perbaiki perbandingan kriteria.
  </div>
  <a href="../perbandingan/input_perbandingan.php" class="btn btn-warning">
    <i class="bi bi-arrow-left"></i> Kembali ke Input Perbandingan
  </a>
<?php endif; ?>

</main>

<?php include_once '../../includes/footer.php'; ?>

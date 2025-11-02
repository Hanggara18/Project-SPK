<?php
include_once '../../config/database.php';

if (isset($_POST['simpan_hasil'])) {
    $id_periode = $_POST['id_periode'];
    $hasil = $_POST['hasil'];

    // Hapus data lama agar tidak dobel
    mysqli_query($conn, "DELETE FROM hasil WHERE id_periode = '$id_periode'");

    // Urutkan skor tertinggi ke terendah
    arsort($hasil);
    $rank = 1;
    $berhasil = true;

    foreach ($hasil as $id_siswa => $skor) {
        $skor = floatval($skor);
        $ranking = $rank++;

        $query = "INSERT INTO hasil (id_periode, id_siswa, total, ranking)
                  VALUES ('$id_periode', '$id_siswa', '$skor', '$ranking')";
        if (!mysqli_query($conn, $query)) {
            $berhasil = false;
            break;
        }
    }

    if ($berhasil) {
        // Redirect ke halaman SAW dengan notifikasi sukses
        header("Location: saw.php?message=" . urlencode("✅ Hasil SAW berhasil disimpan ke sistem!") . "&type=success");
        exit;
    } else {
        // Redirect ke halaman SAW dengan notifikasi gagal
        header("Location: saw.php?message=" . urlencode("❌ Gagal menyimpan hasil SAW.") . "&type=danger");
        exit;
    }
} else {
    // Jika diakses langsung tanpa POST, kembalikan ke SAW
    header("Location: saw.php");
    exit;
}
?>

<?php
if (!isset($_POST['nama'])) {
    header("Location: index.php");
    exit;
}

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$matkul = $_POST['matkul'];
$tugas = $_POST['tugas'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];

/* Hitung Nilai Akhir */
$nilaiAkhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);

/* Konversi Nilai */
if ($nilaiAkhir >= 85) {
    $nilaiHuruf = "A";
    $status = "Lulus (Sangat Memuaskan)";
    $warna = "#d4edda"; // hijau muda
} elseif ($nilaiAkhir >= 70) {
    $nilaiHuruf = "B";
    $status = "Lulus (Memuaskan)";
    $warna = "#d4edda";
} elseif ($nilaiAkhir >= 60) {
    $nilaiHuruf = "C";
    $status = "Lulus (Cukup)";
    $warna = "#d4edda";
} elseif ($nilaiAkhir >= 40) {
    $nilaiHuruf = "D";
    $status = "Tidak Lulus (Kurang)";
    $warna = "#f8d7da"; // merah muda
} else {
    $nilaiHuruf = "E";
    $status = "Tidak Lulus (Gagal)";
    $warna = "#f8d7da";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Nilai Mahasiswa</title>
    <link rel="stylesheet" href="stylephp/stylehitungnilai.css">
</head>

<body>

    <table>
        <tr>
            <th colspan="2">Data Mahasiswa</th>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Nama</td>
            <td><?= $nama ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>NIM</td>
            <td><?= $nim ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Mata Kuliah</td>
            <td><?= $matkul ?></td>
        </tr>

        <tr>
            <th colspan="2">Detail Nilai</th>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Nilai Tugas</td>
            <td><?= $tugas ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Nilai UTS</td>
            <td><?= $uts ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Nilai UAS</td>
            <td><?= $uas ?></td>
        </tr>

        <tr>
            <th colspan="2">Hasil Akhir</th>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Nilai Akhir</td>
            <td><?= number_format($nilaiAkhir, 2) ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Nilai Huruf</td>
            <td><?= $nilaiHuruf ?></td>
        </tr>
        <tr style="background-color: <?= $warna ?>;">
            <td>Status</td>
            <td><?= $status ?></td>
        </tr>
    </table>

    <a href="index.php">Kembali ke Form</a>

</body>

</html>
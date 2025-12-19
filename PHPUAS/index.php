<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Nilai Mahasiswa</title>
    <link rel="stylesheet" href="stylephp/stylephp.css">
</head>

<body>

    <form action="hitung_nilai.php" method="post">
        <h2>Input Nilai Mahasiswa</h2>

        <label>Nama Mahasiswa</label>
        <input type="text" name="nama" required>

        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Mata Kuliah</label>
        <select name="matkul" required>
            <option value="Pemrograman Web">Pemrograman Web</option>
            <option value="Basis Data">Basis Data</option>
            <option value="Jaringan Komputer">Jaringan Komputer</option>
        </select>

        <label>Nilai Tugas</label>
        <input type="number" name="tugas" min="0" max="100" required>

        <label>Nilai UTS</label>
        <input type="number" name="uts" min="0" max="100" required>

        <label>Nilai UAS</label>
        <input type="number" name="uas" min="0" max="100" required>

        <button type="submit">Hitung Nilai</button>
    </form>

</body>

</html>
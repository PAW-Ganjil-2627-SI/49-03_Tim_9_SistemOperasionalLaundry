<?php
require_once 'Connection.php';

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama_mc001'];
    $kapasitas = $_POST['kapasitas_kg'];
    $status = $_POST['status_operasional'];

    $query = "INSERT INTO mesincuci (nama_mc001, kapasitas_kg, status_operasional)
              VALUES ('$nama', '$kapasitas', '$status')";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: DaftarMesin.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mesin</title>
</head>

<body>

    <h1>Tambah Mesin</h1>

    <form method="POST">

        <label>Nama Mesin</label>
        <br>
        <input type="text" name="nama_mc001" required>

        <br><br>

        <label>Kapasitas (kg)</label>
        <br>
        <input type="number" name="kapasitas_kg" required>

        <br><br>

        <label>Status Operasional</label>
        <br>

        <select name="status_operasional" required>
            <option value="Aktif">Aktif</option>
            <option value="Maintenance">Maintenance</option>
        </select>

        <br><br>

        <button type="submit" name="simpan">
            Simpan
        </button>

        <a href="DaftarMesin.php">
            Kembali
        </a>

    </form>

</body>
</html>
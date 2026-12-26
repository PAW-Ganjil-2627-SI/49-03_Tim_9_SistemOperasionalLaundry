<?php
require_once 'Connection.php';

$id = $_GET['id'];

$query = "SELECT * FROM mesincuci WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data mesin tidak ditemukan.");
}

if (isset($_POST['update'])) {

    $nama = $_POST['nama_mc001'];
    $kapasitas = $_POST['kapasitas_kg'];
    $status = $_POST['status_operasional'];

    $queryUpdate = "UPDATE mesincuci SET nama_mc001 = '$nama', kapasitas_kg = '$kapasitas', status_operasional = '$status' 
                    WHERE id = '$id'";

    $resultUpdate = mysqli_query($koneksi, $queryUpdate);

    if ($resultUpdate) {
        header("Location: DaftarMesin.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mesin</title>
</head>

<body>

    <h1>Edit Mesin</h1>

    <form method="POST">

        <label>Nama Mesin</label>
        <br>

        <input
            type="text"
            name="nama_mc001"
            value="<?= htmlspecialchars($data['nama_mc001']); ?>"
            required
        >

        <br><br>

        <label>Kapasitas (kg)</label>
        <br>

        <input
            type="number"
            name="kapasitas_kg"
            value="<?= $data['kapasitas_kg']; ?>"
            required
        >

        <br><br>

        <label>Status Operasional</label>
        <br>

        <select name="status_operasional">

            <option value="Aktif"
                <?= $data['status_operasional'] == 'Aktif' ? 'selected' : ''; ?>>
                Aktif
            </option>

            <option value="Maintenance"
                <?= $data['status_operasional'] == 'Maintenance' ? 'selected' : ''; ?>>
                Maintenance
            </option>

        </select>

        <br><br>

        <button type="submit" name="update">
            Update
        </button>

        <a href="DaftarMesin.php">
            Kembali
        </a>

    </form>

</body>
</html>
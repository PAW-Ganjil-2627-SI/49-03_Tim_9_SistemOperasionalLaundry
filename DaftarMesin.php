<?php
require_once 'Connection.php';

$query = "SELECT * FROM mesincuci ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mesin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #e8caca;
        }

        a {
            margin-right: 10px;
        }

        .btn-tambah {
            display: inline-block;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>Daftar Mesin</h1>

    <p>
        Kelola data mesin cuci dan pengering yang digunakan
        dalam operasional laundry.
    </p>

    <a href="index.php">Homepage</a>
    <br><br>

    <a class="btn-tambah" href="TambahMesin.php">
        Tambah Mesin
    </a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Mesin</th>
            <th>Kapasitas</th>
            <th>Status Operasional</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?= $row['id']; ?></td>

            <td>
                <?= htmlspecialchars($row['nama_mc001']); ?>
            </td>

            <td>
                <?= $row['kapasitas_kg']; ?> kg
            </td>

            <td>
                <?= htmlspecialchars($row['status_operasional']); ?>
            </td>

            <td>
                <a href="EditMesin.php?id=<?= $row['id']; ?>">
                    Edit
                </a>

                <a href="HapusMesin.php?id=<?= $row['id']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?');">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>
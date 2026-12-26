<?php
require_once 'Connection.php';

$id = $_GET['id'];

$query = "DELETE FROM mesincuci WHERE id = '$id'";

$result = mysqli_query($koneksi, $query);

if ($result) {
    header("Location: DaftarMesin.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
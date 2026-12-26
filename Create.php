```php
<?php
include 'Connection.php';

if (isset($_POST['create'])) {
    $KodeMesin = $_POST['Kode Mesin'];
    $NamaMesin = $_POST['Nama Mesin'];
    $Jenis = $_POST['Jenis'];
    $Merk = $_POST['Merk'];
    $Kapasitas = $_POST['Kapasitas'];
    $StatusOperasional = $_POST['Status Operasional'];

    $query = "INSERT INTO DaftarMesin
        (`Kode Mesin`, `Nama Mesin`, `Jenis`, `Merk`, `Kapasitas`, `StatusOperasional`)
        VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $KodeMesin,
        $NamaMesin,
        $Jenis,
        $Merk,
        $Kapasitas,
        $StatusOperasional
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: DaftarMesin.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>
```
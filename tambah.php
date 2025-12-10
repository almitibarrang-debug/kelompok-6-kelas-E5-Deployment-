<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Deployment</title>
</head>
<body>

<h2>Tambah Data Deployment</h2>

<form method="POST">
    Nama:<br>
    <input type="text" name="nama" required><br><br>
    IP Address:<br>
    <input type="text" name="ip" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $ip = $_POST['ip'];

    mysqli_query($conn, "INSERT INTO deployment (nama, ip)
                         VALUES ('$nama', '$ip')");

    echo "<script>alert('Data berhasil ditambahkan!'); 
    location.href='index.php';</script>";
}
?>

</body>
</html>

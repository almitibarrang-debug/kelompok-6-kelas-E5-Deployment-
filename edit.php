<?php include "db.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM deployment WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Deployment</title>
</head>
<body>

<h2>Edit Data Deployment</h2>

<form method="POST">
    Nama:<br>
    <input type="text" name="nama" value="<?= $row['nama'] ?>" required><br><br>

    IP Address:<br>
    <input type="text" name="ip" value="<?= $row['ip'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $ip = $_POST['ip'];

    mysqli_query($conn, "UPDATE deployment SET 
                        nama='$nama', ip='$ip' 
                        WHERE id=$id");

    echo "<script>alert('Update berhasil!'); 
    location.href='index.php';</script>";
}
?>

</body>
</html>

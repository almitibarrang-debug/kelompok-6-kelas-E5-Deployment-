<?php
require "db.php";

$result = mysqli_query($conn, "SELECT * FROM deployment");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Deployment - PHP</title>
</head>
<body>
    <h2>Data Deployment</h2>
    <a href="tambah.php"><button>+ Tambah Data</button></a><br><br>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>IP Address</th>
            <th>Aksi</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['ip']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>"><button>Edit</button></a>
                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')"><button style="background-color: red; color: white;">Hapus</button></a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

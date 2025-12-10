<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $delete = mysqli_query($conn, "DELETE FROM deployment WHERE id=$id");
    
    if ($delete) {
        echo "<script>alert('Data berhasil dihapus!'); 
        location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); 
        location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak valid!'); 
    location.href='index.php';</script>";
}
?>

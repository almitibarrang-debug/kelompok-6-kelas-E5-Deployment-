<?php
require "db.php";

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // GET -> ambil semua data
    case 'GET':
        $sql = mysqli_query($conn, "SELECT * FROM deployment");
        $data = mysqli_fetch_all($sql, MYSQLI_ASSOC);
        echo json_encode($data);
        break;

    // POST -> tambah data
    case 'POST':
        $nama = $_POST['nama'];
        $ip   = $_POST['ip'];

        $insert = mysqli_query($conn, "INSERT INTO deployment(nama, ip) VALUES('$nama', '$ip')");

        echo json_encode([
            "status" => $insert ? "success" : "failed"
        ]);
    break;

    // DELETE -> hapus data
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $id = $_DELETE['id'];

        $delete = mysqli_query($conn, "DELETE FROM deployment WHERE id=$id");

        echo json_encode([
            "status" => $delete ? "success" : "failed"
        ]);
    break;

    default:
        echo json_encode(["message" => "Unsupported method"]);
}

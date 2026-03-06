<?php
// 1) Header: bilang ke client kalau outputnya JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// 2) Endpoint ini khusus GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan. Pakai GET."]);
    exit;
}

// 3) Panggil file Database & Model
include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

// 4) Koneksi database
$database = new Database();
$db = $database->getConnection();

// 5) Buat objek mahasiswa dan panggil read()
$mahasiswa = new Mahasiswa($db);
$stmt = $mahasiswa->read();

// 6) Ambil hasil query, ubah jadi array
$data = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data[] = [
        "id" => $row["id"],
        "npm" => $row["npm"],
        "nama" => $row["nama"],
        "jurusan" => $row["jurusan"]
    ];
}

// 7) Balikin JSON
if (count($data) > 0) {
    http_response_code(200);
    echo json_encode($data);
} else {
    http_response_code(404);
    echo json_encode(["message" => "Data tidak ditemukan."]);
}
?>
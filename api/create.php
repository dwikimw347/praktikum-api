<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan. Pakai POST."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

$database = new Database();
$db = $database->getConnection();

$mahasiswa = new Mahasiswa($db);

// Ambil body JSON dari request
$input = file_get_contents("php://input");
$data = json_decode($input);

// Validasi data wajib ada
if (!empty($data->npm) && !empty($data->nama) && !empty($data->jurusan)) {

    $mahasiswa->npm = $data->npm;
    $mahasiswa->nama = $data->nama;
    $mahasiswa->jurusan = $data->jurusan;

    if ($mahasiswa->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Mahasiswa berhasil ditambahkan."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal menambahkan mahasiswa."]);
    }

} else {
    http_response_code(400);
    echo json_encode(["message" => "Data tidak lengkap. Wajib npm, nama, jurusan."]);
}
?>
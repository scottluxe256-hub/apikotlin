<?php
require_once 'db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
    $stmt->execute([$id]);
    $siswa = $stmt->fetch();
    
    if ($siswa) {
        echo json_encode(["status" => true, "data" => $siswa]);
    } else {
        echo json_encode(["status" => false, "message" => "Data tidak ditemukan!"]);
    }
} else {
    $stmt = $pdo->query("SELECT * FROM siswa ORDER BY id DESC");
    $siswa = $stmt->fetchAll();
    
    echo json_encode(["status" => true, "data" => $siswa]);
}
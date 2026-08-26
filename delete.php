<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $_GET['id'] ?? $data['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(["status" => false, "message" => "ID siswa wajib diisi!"]);
    exit;
}

$stmt = $pdo->prepare("SELECT foto FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if ($siswa && $siswa['foto']) {
    $filepath = __DIR__ . '/uploads/' . $siswa['foto'];
    if (file_exists($filepath)) {
        unlink($filepath);
    }
}

$stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(["status" => true, "message" => "Data siswa berhasil dihapus!"]);
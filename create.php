<?php
require_once 'db.php';

$nis           = $_POST['nis'] ?? '';
$nama          = $_POST['nama'] ?? '';
$tempat_lahir  = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$alamat        = $_POST['alamat'] ?? '';
$hobi          = $_POST['hobi'] ?? '';
$cita_cita     = $_POST['cita_cita'] ?? '';

if (empty($nis) || empty($nama)) {
    echo json_encode(["status" => false, "message" => "NIS dan Nama wajib diisi!"]);
    exit;
}

$foto_name = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_name = time() . '_' . uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto_name);
}

try {
    $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama, tempat_lahir, tanggal_lahir, alamat, hobi, cita_cita, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nis, $nama, $tempat_lahir, $tanggal_lahir, $alamat, $hobi, $cita_cita, $foto_name]);
    
    echo json_encode(["status" => true, "message" => "Data siswa berhasil ditambahkan!"]);
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => "Gagal menambah data: " . $e->getMessage()]);
}
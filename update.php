<?php
require_once 'db.php';

$id            = $_POST['id'] ?? $_GET['id'] ?? null;
$nis           = $_POST['nis'] ?? '';
$nama          = $_POST['nama'] ?? '';
$tempat_lahir  = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$alamat        = $_POST['alamat'] ?? '';
$hobi          = $_POST['hobi'] ?? '';
$cita_cita     = $_POST['cita_cita'] ?? '';

if (!$id) {
    echo json_encode(["status" => false, "message" => "ID siswa wajib diisi!"]);
    exit;
}

$stmt = $pdo->prepare("SELECT foto FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$existing = $stmt->fetch();

if (!$existing) {
    echo json_encode(["status" => false, "message" => "Data siswa tidak ditemukan!"]);
    exit;
}

$foto_name = $existing['foto'];

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = __DIR__ . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    if ($foto_name && file_exists($upload_dir . $foto_name)) {
        unlink($upload_dir . $foto_name);
    }
    
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $foto_name = time() . '_' . uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto_name);
}

try {
    $stmt = $pdo->prepare("UPDATE siswa SET nis=?, nama=?, tempat_lahir=?, tanggal_lahir=?, alamat=?, hobi=?, cita_cita=?, foto=? WHERE id=?");
    $stmt->execute([$nis, $nama, $tempat_lahir, $tanggal_lahir, $alamat, $hobi, $cita_cita, $foto_name, $id]);
    
    echo json_encode(["status" => true, "message" => "Data siswa berhasil diubah!"]);
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => "Gagal mengubah data: " . $e->getMessage()]);
}
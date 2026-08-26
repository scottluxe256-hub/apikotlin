<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$username = trim($data['username'] ?? '');
$email    = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');
$role     = trim($data['role'] ?? 'user');

if (empty($username) || empty($email) || empty($password)) {
    echo json_encode(["status" => false, "message" => "Username, email, dan password wajib diisi!"]);
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $hashed_password, $role]);
    
    echo json_encode(["status" => true, "message" => "Registrasi berhasil!"]);
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => "Username sudah digunakan!"]);
}
<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if (empty($username) || empty($password)) {
    echo json_encode(["status" => false, "message" => "Username dan password wajib diisi!"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, username, email, password, role FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    unset($user['password']); // Hapus hash password dari respon JSON demi keamanan
    echo json_encode([
        "status" => true,
        "message" => "Login berhasil!",
        "data" => $user
    ]);
} else {
    echo json_encode(["status" => false, "message" => "Username atau password salah!"]);
}
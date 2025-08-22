<?php
require_once "functions.php";

$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';
$role = $data['role'] ?? 'viewer';

if (!$username || !$password) {
    jsonResponse(['error'=>'Username and password required'], 400);
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $conn->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
$stmt->bind_param("sss",$username,$hash,$role);
if ($stmt->execute()) {
    jsonResponse(['message'=>'User registered']);
} else {
    jsonResponse(['error'=>'Username exists'],400);
}
?>

<?php
require_once "functions.php";

$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s",$username);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if ($user && password_verify($password,$user['password'])) {
    $token = generateToken($user);
    jsonResponse(['token'=>$token]);
} else {
    jsonResponse(['error'=>'Invalid credentials'],401);
}
?>

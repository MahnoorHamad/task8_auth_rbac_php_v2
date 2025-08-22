<?php
require_once "functions.php";
$headers = getallheaders();
list($type,$token) = explode(' ',$headers['Authorization'],2);
$payload = verifyToken($token);
if (!$payload || $payload['role']!=='admin') jsonResponse(['error'=>'Forbidden'],403);

$res = $conn->query("SELECT id,username,role,created_at FROM users");
$users = $res->fetch_all(MYSQLI_ASSOC);
jsonResponse($users);
?>

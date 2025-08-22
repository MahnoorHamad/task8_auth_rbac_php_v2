<?php
require_once "config.php";

function generateToken($user) {
    $header = base64_encode(json_encode(['alg'=>'HS256','typ'=>'JWT']));
    $payload = base64_encode(json_encode(['id'=>$user['id'], 'username'=>$user['username'], 'role'=>$user['role']]));
    $signature = hash_hmac('sha256', "$header.$payload", 'secretkey', true);
    return "$header.$payload.".base64_encode($signature);
}

function verifyToken($token) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;
    list($header, $payload, $signature) = $parts;
    $valid = base64_encode(hash_hmac('sha256', "$header.$payload", 'secretkey', true));
    if (!hash_equals($valid, $signature)) return null;
    return json_decode(base64_decode($payload), true);
}

function jsonResponse($data, $code=200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>

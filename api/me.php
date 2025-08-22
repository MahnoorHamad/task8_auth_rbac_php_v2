<?php
require_once "functions.php";

$headers = getallheaders();
if (!isset($headers['Authorization'])) jsonResponse(['error'=>'No token'],401);
list($type,$token) = explode(' ',$headers['Authorization'],2);
$payload = verifyToken($token);
if (!$payload) jsonResponse(['error'=>'Invalid token'],401);

jsonResponse(['user'=>$payload]);
?>

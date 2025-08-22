<?php
require_once "functions.php";

$method = $_SERVER['REQUEST_METHOD'];
$headers = getallheaders();
$auth = $headers['Authorization'] ?? '';
$payload = null;
if ($auth) {
    list($type,$token) = explode(' ',$auth,2);
    $payload = verifyToken($token);
}

switch($method){
    case 'GET':
        $res = $conn->query("SELECT c.*, u.username FROM content c JOIN users u ON c.user_id=u.id ORDER BY c.id DESC");
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        jsonResponse($rows);
    case 'POST':
        if(!$payload) jsonResponse(['error'=>'Unauthorized'],401);
        if(!in_array($payload['role'],['admin','editor'])) jsonResponse(['error'=>'Forbidden'],403);
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("INSERT INTO content (user_id,title,body) VALUES (?,?,?)");
        $stmt->bind_param("iss",$payload['id'],$data['title'],$data['body']);
        $stmt->execute();
        jsonResponse(['message'=>'Content created']);
    case 'DELETE':
        if(!$payload) jsonResponse(['error'=>'Unauthorized'],401);
        parse_str($_SERVER['QUERY_STRING'],$q);
        $id=$q['id']??0;
        $res = $conn->query("SELECT * FROM content WHERE id=$id");
        $c = $res->fetch_assoc();
        if(!$c) jsonResponse(['error'=>'Not found'],404);
        if($payload['role']!=='admin' && $c['user_id']!=$payload['id']) jsonResponse(['error'=>'Forbidden'],403);
        $conn->query("DELETE FROM content WHERE id=$id");
        jsonResponse(['message'=>'Deleted']);
}
?>

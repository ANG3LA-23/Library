<?php
header("Content-type:application/json;charset=utf-8");

require_once __DIR__."/config/db.php";

if($_SERVER["REQUEST_METHOD"]!=="GET") {
    http_response_code(405);
    echo json_encode([
        "success" =>false,
        "message" =>"GET requests only."
    ]);
    exit;
}

try {
    $sql="SELECT member_code, full_name, email, phone, member_type
    FROM members
    ORDER BY id DESC";

    $stmt = $pdo->query($sql);
    $members = $stmt->fetchAll();

    echo json_encode([
        "success"=>true,
        "members"=> $members
    ]);
}catch(PDOException$e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success"=>false,
        "message"=>"Unable to retrieve members."
    ]);
}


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
    $sql="SELECT id, title, author, category, quantity, available_copies
    FROM book
    ORDER BY id DESC";

    $stmt = $pdo->query($sql);
    $book = $stmt->fetchAll();

    echo json_encode([
        "success"=>true,
        "books"=> $book
    ]);
}catch(PDOException$e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success"=>false,
        "message"=>"Unable to retrieve books."
    ]);
}


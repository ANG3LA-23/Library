<?php
header("Content-Type:application/json;charset=utf-8");

require_once __DIR__."/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success"=> false, "message"=>"POST requests only."]);
    exit;
}

$title = trim($_POST["title"] ?? "");
$author = trim($_POST["author"] ?? "");
$category = trim($_POST["category"] ?? "");
$quantityInput = $_POST["quantity"] ?? "";

$allowedCategories = [
    "ICT", "Business","Science","Literature","Other"
];

//Validate quantity as an integer
$quantity = filter_var(
    $quantityInput,
    FILTER_VALIDATE_INT
);

if ($title === "" || strlen($title) > 100){
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid title."
    ]);
    exit;
}

if ($author === "" || strlen($author) > 255){
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid author."
    ]);
    exit;
}

if (
    $category === "" || strlen($category) > 50 ||
    !in_array($category, $allowedCategories, true)
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid category."
    ]);
    exit;
}

if ($quantity === false || $quantity < 1 || $quantity > 1000) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Quantity must be a positive integer between 1 and 1000."
    ]);
    exit;
}

try {

//Generate the new book code
$stmt = $pdo->query(
    "SELECT COALESCE (MAX(id), 0) +1 AS next_id FROM book"
);

$nextId = (int) $stmt->fetch()["next_id"];
$bookCode = "BK" . str_pad(
    $nextId,
    3,
    "0",
    STR_PAD_LEFT
);

//Insert the new book into MySQL
    $sql = "INSERT INTO book
    (book_code, title, author, category,
    quantity, available_copies)
    VALUES
    (:book_code, :title, :author, :category,
    :quantity, :available_copies)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":book_code" => $bookCode,
        ":title" => $title,
        ":author" => $author,
        ":category" => $category,
        ":quantity" => $quantity,
        ":available_copies" => $quantity
    ]);

    echo json_encode ([
        "success" => true,
        "message" => "Book saved successfully.",
        "book" => [
            "book_code" => $bookCode,
            "title" => $title,
            "author" => $author,
            "category" => $category,
            "quantity" => $quantity,
            "available_copies" => $quantity
        ]
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "The book could not be saved. Please try again."
    ]);
  }
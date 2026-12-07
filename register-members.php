<?php
header("Content-Type: application/json;charset=utf-8");

require_once _DIR_ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}

// Get form data
$member_code = trim($_POST["member_code"] ?? "");
$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$member_type = trim($_POST["member_type"] ?? "");

// Validate fields
if (
    empty($member_code) ||
    empty($full_name) ||
    empty($email) ||
    empty($phone) ||
    empty($member_type)
) {
    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields"
   ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Enter a valid address"
    ]);
    exit;
}

// Insert member into database
$sql = "INSERT INTO members
(member_code, full_name, email, phone, member_type)
VALUES (:member_code, :full_name, :email, :phone, :member_type)";

$stmt = $pdo->prepare($sql);

if ($stmt->execute([
   ":member_code" => $member_code,
    ":full_name" => $full_name,
    ":email" => $email,
    ":phone" => $phone,
    ":member_type" => $member_type
])) {
    echo json_encode([
        "success" => true,
        "message" => "Member registered successfully"
        "member" => [
            "member_code" => $member_code,
            "full_name" => $full_name,
            "email" => $email,
            "phone" => $phone,
            "member_type" => $member_type
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to register member"
    ]);
}
?>
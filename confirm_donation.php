<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "Please log in first.";
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
if (isset($input['request_id'])) {
    $user_id = $_SESSION['user_id'];
    $request_id = $input['request_id'];

    $stmt = $conn->prepare("INSERT INTO donations (user_id, request_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $request_id);

    if ($stmt->execute()) {
        echo "✅ Thank you for volunteering to donate!";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Missing request ID.";
}
?>
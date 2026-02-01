
<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $contact     = $_POST['contact'];
    $blood_group = $_POST['blood_group'];
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO users (name, email, contact, blood_group, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $contact, $blood_group, $password);

    if ($stmt->execute()) {
        header("Location: login.html");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

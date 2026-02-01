<?php
session_start();
require 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    echo "You must be logged in to submit a request.";
    exit;
}

$email = $_SESSION['email'];  // ✅ Get logged-in user's email

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $requester_name = $_POST['requester_name'];

    $contact = $_POST['contact'];
    $relation = $_POST['relation'];
    $urgent = $_POST['urgent'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $hospital = $_POST['hospital'];

    $patient_name = $_POST['patient_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];
    $component = $_POST['component'];
    $diagnosis = $_POST['diagnosis'];

    $admitted = $_POST['admitted'];
    $received_before = $_POST['received_before'];
    $surgery = $_POST['surgery'];
    $complications = $_POST['complications'];

    $preferred_gender = $_POST['preferred_gender'];
    $donor_note = $_POST['donor_note'];

    $document_path = "";
    if (isset($_FILES['document']) && $_FILES['document']['error'] == 0) {
        $upload_dir = "uploads/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $document_path = $upload_dir . basename($_FILES["document"]["name"]);
        move_uploaded_file($_FILES["document"]["tmp_name"], $document_path);
    }

    $stmt = $conn->prepare("INSERT INTO requests (
        requester_name, reg_no, contact, requester_email, relation, urgent, date_needed, time_needed, hospital,
        patient_name, age, gender, blood_group, units, component, diagnosis,
        admitted, received_before, surgery, complications,
        document_path, share_contact, preferred_gender, donor_note
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssssssssssiississsssssss",
        $requester_name, $reg_no, $contact, $email, $relation, $urgent, $date, $time, $hospital,
        $patient_name, $age, $gender, $blood_group, $units, $component, $diagnosis,
        $admitted, $received_before, $surgery, $complications,
        $document_path, $share_contact, $preferred_gender, $donor_note
    );

    if ($stmt->execute()) {
        echo "Request submitted successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

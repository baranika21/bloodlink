<?php
session_start();
require 'db.php';

if (!isset($_SESSION['email'])) {
  echo "<p>You must be logged in to view your requests.</p>";
  exit;
}

$loggedInEmail = $_SESSION['email'];

$requestStmt = $conn->prepare("
  SELECT r.id, r.patient_name, r.blood_group, r.units, r.hospital, r.diagnosis, r.submitted_at 
  FROM requests r
  WHERE r.requester_email = ?
  ORDER BY r.submitted_at DESC
");
$requestStmt->bind_param("s", $loggedInEmail);
$requestStmt->execute();
$requests = $requestStmt->get_result();

if ($requests->num_rows === 0) {
  echo "<p>You haven't submitted any blood requests.</p>";
  exit;
}

while ($row = $requests->fetch_assoc()) {
  echo "<div class='request-card'>";
  echo "<h3>Patient: " . htmlspecialchars($row['patient_name']) . "</h3>";
  echo "<p><strong>Blood Group:</strong> " . htmlspecialchars($row['blood_group']) . "</p>";
  echo "<p><strong>Units:</strong> " . htmlspecialchars($row['units']) . "</p>";
  echo "<p><strong>Hospital:</strong> " . htmlspecialchars($row['hospital']) . "</p>";
  echo "<p><strong>Reason:</strong> " . htmlspecialchars($row['diagnosis']) . "</p>";
  echo "<p><strong>Requested On:</strong> " . htmlspecialchars($row['submitted_at']) . "</p>";

  $donorStmt = $conn->prepare("
  

    SELECT u.email AS donor_email, u.name, u.contact, u.blood_group
     FROM donations d
     JOIN users u ON d.user_id = u.id
     WHERE d.request_id = ?

  ");
  $donorStmt->bind_param("i", $row['id']);
  $donorStmt->execute();
  $donors = $donorStmt->get_result();

  if ($donors->num_rows > 0) {
    echo "<h4>Confirmed Donors:</h4><ul>";
    while ($donor = $donors->fetch_assoc()) {
      echo "<li>";
      echo "<strong>Name:</strong> " . htmlspecialchars($donor['name']) . "<br>";
      echo "<strong>Email:</strong> " . htmlspecialchars($donor['donor_email']) . "<br>";
      echo "<strong>Contact:</strong> " . htmlspecialchars($donor['contact']) . "<br>";
      echo "<strong>Blood Group:</strong> " . htmlspecialchars($donor['blood_group']);
      echo "</li><br>";
    }
    echo "</ul>";
  } else {
    echo "<p><em>No donors have confirmed for this request yet.</em></p>";
  }

  echo "</div><hr>";
}
?>

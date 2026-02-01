<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
  echo "<p>Please log in to view your donations.</p>";
  exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
  SELECT r.patient_name, r.blood_group, r.units, r.hospital, d.confirmed_at
  FROM donations d
  JOIN requests r ON d.request_id = r.id
  WHERE d.user_id = ?
  ORDER BY d.confirmed_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "<p>You haven't confirmed any donations yet.</p>";
  exit;
}

while ($row = $result->fetch_assoc()) {
  echo "<div class='request-card'>";
  echo "<h3>Patient: " . htmlspecialchars($row['patient_name']) . "</h3>";
  echo "<p><strong>Blood Group:</strong> " . htmlspecialchars($row['blood_group']) . "</p>";
  echo "<p><strong>Units:</strong> " . htmlspecialchars($row['units']) . "</p>";
  echo "<p><strong>Hospital:</strong> " . htmlspecialchars($row['hospital']) . "</p>";
  echo "<p><strong>Confirmed On:</strong> " . htmlspecialchars($row['confirmed_at']) . "</p>";
  echo "</div><hr>";
}
?>

<?php
require 'db.php';

/*$result = $conn->query("SELECT id, patient_name, blood_group, units, hospital, diagnosis, date_needed, time_needed, contact, requester_email FROM requests ORDER BY submitted_at DESC");
*/
$result = $conn->query("
  SELECT id, patient_name, blood_group, units, hospital, diagnosis, date_needed, time_needed, contact, 
  requester_email
  FROM requests
  WHERE CONCAT(date_needed, ' ', time_needed) >= NOW()
  ORDER BY submitted_at DESC
");


if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<div class='request-card' data-request-id='" . $row['id'] . "'>";
    echo "<h3>Patient: " . htmlspecialchars($row['patient_name']) . "</h3>";
    echo "<p><strong>Blood Group:</strong> " . htmlspecialchars($row['blood_group']) . "</p>";
    echo "<p><strong>Units:</strong> " . htmlspecialchars($row['units']) . "</p>";
    echo "<p><strong>Hospital:</strong> " . htmlspecialchars($row['hospital']) . "</p>";
    echo "<p><strong>Reason:</strong> " . htmlspecialchars($row['diagnosis']) . "</p>";
    echo "<p><strong>Need on:</strong> " . htmlspecialchars($row['date_needed']) . " at " . htmlspecialchars($row['time_needed']) . "</p>";
    echo "<p><strong>Contact:</strong> " . htmlspecialchars($row['contact']) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($row['requester_email']) . "</p>";


    echo "<button class='donate-btn'>Donate Now</button>";
    echo "</div>";
  }
} else {
  echo "<p>No blood requests found.</p>";
}
?>

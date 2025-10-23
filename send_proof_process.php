<?php
session_start();
include("connection.php");

if ($_SESSION['role'] !== 'pensioner') {
  header("Location: login.php?error=Access denied");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['image_data'])) {
  $national_id = $_POST['national_id'];
  $image_data = $_POST['image_data'];

  // Define submission window (e.g., 90 days)
  $period_days = 90;
  $cutoff = date('Y-m-d H:i:s', strtotime("-$period_days days"));

  // Check if a recent submission exists
  $check = $conn->prepare("SELECT submitted_at FROM proof_of_life WHERE national_id = ? AND submitted_at > ?");
  $check->bind_param("ss", $national_id, $cutoff);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "<p style='color:red;'>❌ You have already submitted your proof of life for this period.</p><a href='pensioner_dashboard.php'>Back to Dashboard</a>";
    $check->close();
    exit();
  }
  $check->close();

  // Decode and save image
  $image_parts = explode(";base64,", $image_data);
  $image_base64 = base64_decode($image_parts[1]);
  $filename = "uploads/" . $national_id . "_" . time() . ".png";
  file_put_contents($filename, $image_base64);

  // Insert or update record
  $stmt = $conn->prepare("
    INSERT INTO proof_of_life (national_id, selfie_path, submitted_at)
    VALUES (?, ?, CURRENT_TIMESTAMP)
    ON DUPLICATE KEY UPDATE selfie_path = VALUES(selfie_path), submitted_at = CURRENT_TIMESTAMP
  ");
  $stmt->bind_param("ss", $national_id, $filename);

  if ($stmt->execute()) {
    echo "<p style='color:green;'>✅ Proof of life submitted successfully!</p><a href='pensioner_dashboard.php'>Back to Dashboard</a>";
  } else {
    echo "<p style='color:red;'>❌ Error saving proof: " . htmlspecialchars($stmt->error) . "</p>";
  }

  $stmt->close();
}
?>

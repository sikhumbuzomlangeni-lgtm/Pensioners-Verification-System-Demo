<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?error=Access denied");
  exit();
}

include 'connection.php'; // adjust to your actual DB connection file

// Sanitize inputs
$user_type = $_POST['user_type'];
$identifier = trim($_POST['identifier']);
$new_password = $_POST['new_password'];

if (empty($user_type) || empty($identifier) || empty($new_password)) {
  echo "<p style='color:red;'>❌ All fields are required.</p>";
  exit();
}

// Hash the new password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Determine table and column
if ($user_type === 'pensioner') {
  $table = 'pensioners';
  $column = 'national_id';
} elseif ($user_type === 'admin') {
  $table = 'admins';
  $column = 'email';
} else {
  echo "<p style='color:red;'>❌ Invalid user type selected.</p>";
  exit();
}

// Prepare and execute update
$stmt = $conn->prepare("UPDATE $table SET password = ? WHERE $column = ?");
$stmt->bind_param("ss", $hashed_password, $identifier);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo "<p style='color:green;'>✅ Password reset successfully for <strong>$identifier</strong>.</p>";
  // Optional: log the reset action with timestamp and admin ID
} else {
  echo "<p style='color:red;'>❌ No matching user found or update failed.</p>";
}

$stmt->close();
$conn->close();
?>

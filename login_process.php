<?php
session_start();
include("connection.php");

$identifier = $_POST['identifier'];
$password = $_POST['password'];

if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
  // Admin login
  $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
  $stmt->bind_param("s", $identifier);
  $role = 'admin';
} else {
  // Pensioner login
  $stmt = $conn->prepare("SELECT * FROM pensioners WHERE national_id = ?");
  $stmt->bind_param("s", $identifier);
  $role = 'pensioner';
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();
  if (password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $role;
    $_SESSION['name'] = $user['full_name'];

    // ✅ Ensure national_id is stored for pensioners
    if ($role === 'pensioner') {
      $_SESSION['national_id'] = $user['national_id'];
      header("Location: pensioner_dashboard.php");
    } else {
      header("Location: admin_dashboard.php");
    }
    exit();
  } else {
    header("Location: login.php?error=Incorrect password");
    exit();
  }
} else {
  header("Location: login.php?error=User not found");
  exit();
}
?>

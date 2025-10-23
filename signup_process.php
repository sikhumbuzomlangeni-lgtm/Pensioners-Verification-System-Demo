<?php
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $national_id = $_POST['national_id'];
  $full_name = $_POST['full_name'];
  $dob = $_POST['dob'];
  $phone = $_POST['phone'];
  $password = $_POST['password'];

  
  $check = $conn->prepare("SELECT * FROM pensioner_registry WHERE national_id = ?");
  $check->bind_param("s", $national_id);
  $check->execute();
  $result = $check->get_result();

  if ($result->num_rows === 0) {
    echo "<p style='color:red; text-align:center;'>❌ You are not pre-registered. Please contact the pension office.</p>";
    exit();
  }

  
  $exists = $conn->prepare("SELECT * FROM pensioners WHERE national_id = ?");
  $exists->bind_param("s", $national_id);
  $exists->execute();
  $exists_result = $exists->get_result();

  if ($exists_result->num_rows > 0) {
    echo "<p style='color:red; text-align:center;'>⚠️ You have already registered. <a href='login.php'>Login here</a></p>";
    exit();
  }

  
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  
  $stmt = $conn->prepare("INSERT INTO pensioners (national_id, full_name, dob, phone, password) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $national_id, $full_name, $dob, $phone, $hashed_password);

  if ($stmt->execute()) {
    echo "<p style='color:green; text-align:center;'>✅ Registration successful! <a href='login.php'>Login here</a></p>";
  } else {
    echo "<p style='color:red; text-align:center;'>❌ Signup failed: " . htmlspecialchars($stmt->error) . "</p>";
  }

  $stmt->close();
  $check->close();
  $exists->close();
  $conn->close();
}
?>

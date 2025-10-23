<?php
include("connection.php"); 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $password = $_POST['password'];


  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  
  $stmt = $conn->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $full_name, $email, $hashed_password);

  if ($stmt->execute()) {
    echo "<p class='message'>Admin registered successfully! <a href='login.php'>Login here</a></p>";
  } else {
    echo "<p class='error'>Error: " . htmlspecialchars($stmt->error) . "</p>";
  }

  $stmt->close();
  $conn->close();
}
?>

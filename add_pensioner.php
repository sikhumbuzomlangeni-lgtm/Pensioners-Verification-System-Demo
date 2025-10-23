<?php
session_start();
include("connection.php");
if ($_SESSION['role'] !== 'admin') {
  header("Location: login.php?error=Access denied");
  exit();
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nid = $_POST['national_id'];
  $name = $_POST['full_name'];
  $dob = $_POST['dob'];
  $phone = $_POST['phone'];

  $stmt = $conn->prepare("INSERT INTO pensioner_registry (national_id, full_name, dob, phone) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $nid, $name, $dob, $phone);
  if ($stmt->execute()) {
    $message = "Pensioner added successfully.";
  } else {
    $message = "Error: " . htmlspecialchars($stmt->error);
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Pensioner</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .form-box {
      background: rgba(255,255,255,0.1);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      width: 350px;
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: #0ef;
    }
    input[type="text"], input[type="date"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
      background: #fff;
      color: #000;
    }
    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background: #0ef;
      color: #000;
      font-weight: bold;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background: #00c3ff;
    }
    .message {
      margin-top: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Add Pensioner</h2>
    <form method="POST">
      <input type="text" name="national_id" placeholder="National ID" required>
      <input type="text" name="full_name" placeholder="Full Name" required>
      <input type="date" name="dob" required>
      <input type="text" name="phone" placeholder="Phone">
      <input type="submit" value="Add Pensioner">
    </form>
    <?php if ($message): ?>
      <div class="message"><?= $message ?></div>
    <?php endif; ?>
  </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?error=Access denied");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset User Password</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f0f4f8;
      color: #333;
    }
    .container {
      max-width: 500px;
      margin: 80px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #004466;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }
    input[type="text"],
    input[type="password"],
    select {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type="submit"] {
      width: 100%;
      background-color: #0077b6;
      color: #fff;
      padding: 12px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    input[type="submit"]:hover {
      background-color: #005f8a;
    }
    .back-link {
      text-align: center;
      margin-top: 15px;
    }
    .back-link a {
      color: #0077b6;
      text-decoration: none;
    }
    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Reset User Password</h2>
    <form action="process_admin_reset.php" method="POST">
      <label for="user_type">User Type</label>
      <select name="user_type" id="user_type" required>
        <option value="">-- Select --</option>
        <option value="pensioner">Pensioner</option>
        <option value="admin">Admin</option>
      </select>

      <label for="identifier">National ID (Pensioner) or Email (Admin)</label>
      <input type="text" id="identifier" name="identifier" required>

      <label for="new_password">New Password</label>
      <input type="password" id="new_password" name="new_password" required>

      <input type="submit" value="Reset Password">
    </form>

    <div class="back-link">
      <a href="admin_dashboard.php">← Back to Dashboard</a>
    </div>
  </div>

</body>
</html>

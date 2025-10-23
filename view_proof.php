<?php
session_start();
include("connection.php");


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pensioner') {
  header("Location: login.php?error=Access denied");
  exit();
}

$national_id = $_SESSION['national_id'];


$stmt = $conn->prepare("SELECT full_name, dob, phone FROM pensioners WHERE national_id = ?");
$stmt->bind_param("s", $national_id);
$stmt->execute();
$pensioner_result = $stmt->get_result();
$pensioner = $pensioner_result->fetch_assoc();


$stmt = $conn->prepare("SELECT selfie_path, submitted_at FROM proof_of_life WHERE national_id = ?");
$stmt->bind_param("s", $national_id);
$stmt->execute();
$proof_result = $stmt->get_result();
$proof = $proof_result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Submitted Proof</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .proof-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      text-align: center;
      width: 400px;
    }
    img {
      width: 300px;
      height: auto;
      border: 1px solid #ccc;
      margin-bottom: 10px;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      background: #0ef;
      color: #000;
      font-weight: bold;
      text-decoration: none;
      border-radius: 5px;
      margin-top: 10px;
    }
    .info {
      text-align: left;
      margin-bottom: 20px;
    }
    .info p {
      margin: 5px 0;
    }
  </style>
</head>
<body>
  <div class="proof-box">
    <h2>Your Submitted Proof</h2>
    <div class="info">
      <p><strong>Full Name:</strong> <?= htmlspecialchars($pensioner['full_name']) ?></p>
      <p><strong>National ID:</strong> <?= htmlspecialchars($national_id) ?></p>
      <p><strong>Date of Birth:</strong> <?= htmlspecialchars($pensioner['dob']) ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($pensioner['phone']) ?></p>
    </div>
    <?php if ($proof): ?>
      <p><strong>Submitted on:</strong> <?= htmlspecialchars($proof['submitted_at']) ?></p>
      <img src="<?= htmlspecialchars($proof['selfie_path']) ?>" alt="Your Proof of Life">
    <?php else: ?>
      <p>No proof of life has been submitted yet.</p>
    <?php endif; ?>
    <br>
    <a href="pensioner_dashboard.php" class="btn">Back to Dashboard</a>
  </div>
</body>
</html>

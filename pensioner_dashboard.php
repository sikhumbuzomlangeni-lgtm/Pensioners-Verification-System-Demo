<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pensioner') {
  header("Location: login.php?error=Access denied");
  exit();
}

$name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Pensioner';
$national_id = isset($_SESSION['national_id']) ? $_SESSION['national_id'] : 'N/A';

// Example placeholders — replace with actual DB queries
$last_submission = 'Oct 5, 2025';
$next_due = 'Jan 5, 2026';
$status = 'Verified';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Pensioner Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f0f4f8;
      color: #333;
    }

    .header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: #004466;
      color: #fff;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      z-index: 1000;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .header img {
      height: 50px;
    }

    .header-title {
      flex-grow: 1;
      text-align: center;
      font-size: 24px;
      font-weight: bold;
    }

    .logout-bar {
      position: fixed;
      top: 80px;
      right: 0;
      background-color: #0077b6;
      padding: 10px 20px;
      border-bottom-left-radius: 10px;
      z-index: 999;
    }

    .logout-bar a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 12px;
      background-color: #005f8a;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .logout-bar a:hover {
      background-color: #003f5c;
    }

    .container {
      max-width: 800px;
      margin: 160px auto 40px auto;
      padding: 20px;
    }

    .main {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .main h2 {
      color: #004466;
      margin-top: 0;
    }

    .card {
      background: #e6f2ff;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .card p {
      margin: 8px 0;
    }

    .actions a {
      display: inline-block;
      background: #0077b6;
      color: #fff;
      padding: 10px 15px;
      margin: 10px 10px 0 0;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
    }

    .actions a:hover {
      background: #005f8a;
    }

    .tips {
      background: #f9f9f9;
      padding: 15px;
      border-left: 5px solid #0077b6;
      border-radius: 5px;
    }

    .tips ul {
      padding-left: 20px;
      margin: 0;
    }

    .tips li {
      margin-bottom: 8px;
    }
  </style>
</head>
<body>

  <div class="header">
    <img src="images/mopado_logo.png" alt="MOPADO Logo Left">
    <div class="header-title">MOPADO Pensioner Dashboard</div>
    <img src="images/mopado_logo.png" alt="MOPADO Logo Right">
  </div>

  <div class="logout-bar">
    <a href="logout.php">Logout</a>
  </div>

  <div class="container">
    <div class="main">
      <h2>Welcome, <?= htmlspecialchars($name) ?>!</h2>
      <div class="card">
        <p><strong>National ID:</strong> <?= htmlspecialchars($national_id) ?></p>
        <p><strong>Status:</strong> <span style="color:green;"><?= $status ?></span></p>
        <p><strong>Last Submission:</strong> <?= $last_submission ?></p>
        <p><strong>Next Due:</strong> <?= $next_due ?></p>
      </div>

      <div class="actions">
        <a href="send_proof.php">📤 Submit Proof</a>
        <a href="view_proof.php">👁️ View My Info</a>
        <a href="help.php">❓ Get Help</a>
      </div>

      <div class="tips">
        <h4>Tips for a Successful Submission</h4>
        <ul>
          <li>✅ Use a well-lit selfie</li>
          <li>📍 Allow location access</li>
          <li>📅 Submit only once per 90 days</li>
          <li>📞 Contact support if you need help</li>
        </ul>
      </div>
    </div>
  </div>

</body>
</html>

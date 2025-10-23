<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
  header("Location: login.php?error=Access denied");
  exit();
}

$admin_name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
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
      background-color: #004466;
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
      max-width: 1200px;
      margin: 160px auto 40px auto;
      padding: 20px;
    }

    .section {
      margin-bottom: 40px;
    }

    .section h2 {
      margin-bottom: 15px;
      color: #004466;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
    }

    .stat-card {
      background: #0077b6;
      color: #fff;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      font-weight: bold;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .search-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 20px;
    }

    .search-bar input, .search-bar select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      flex: 1;
      min-width: 200px;
    }

    .search-bar button {
      padding: 10px 20px;
      background: #0077b6;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    .search-bar button:hover {
      background: #005f8a;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }

    .card {
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      font-weight: bold;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      transition: transform 0.2s ease;
      text-decoration: none;
      color: #004466;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    .card span {
      display: block;
      font-size: 28px;
      margin-bottom: 10px;
    }

    .notifications, .documents {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    .notifications ul, .documents ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .notifications li, .documents li {
      margin-bottom: 10px;
      padding: 8px;
      border-bottom: 1px solid #eee;
    }

    .footer {
      text-align: center;
      margin-top: 40px;
      font-size: 0.9em;
      color: #777;
    }
  </style>
</head>
<body>

  <div class="header">
    <img src="images/mopado_logo.png" alt="MOPADO Logo Left">
    <div class="header-title">MOPADO Admin Dashboard</div>
    <img src="images/mopado_logo.png" alt="MOPADO Logo Right">
  </div>

  <div class="logout-bar">
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="container">

    <div class="section">
      <h2>📊 System Overview</h2>
      <div class="stats-grid">
        <div class="stat-card">👥 <strong>1,245</strong><br>Pensioners</div>
        <div class="stat-card">📤 <strong>312</strong><br>Proofs This Month</div>
        <div class="stat-card">⏳ <strong>27</strong><br>Pending Verifications</div>
        <div class="stat-card">⚠️ <strong>5</strong><br>Failed Matches</div>
      </div>
    </div>

    <div class="section">
      <h2>🔍 Search Pensioners</h2>
      <div class="search-bar">
        <input type="text" placeholder="Search by National ID or Name">
        <select>
          <option>Status: All</option>
          <option>Verified</option>
          <option>Pending</option>
          <option>Rejected</option>
        </select>
        <button>Search</button>
      </div>
    </div>

    <div class="section">
      <h2>🛠️ Admin Tools</h2>
      <div class="card-grid">
        <a href="add_admin.php" class="card"><span>👤</span>Add Admin</a>
        <a href="add_pensioner.php" class="card"><span>➕</span>Add Pensioner</a>
        <a href="view_all_proofs.php" class="card"><span>📄</span>View Proofs</a>
        <a href="list_pensioners.php" class="card"><span>📋</span>Pensioner List</a>
        <a href="admin_reset_password.php" class="card"><span>🔐</span>Reset Password</a>
        <a href="#" class="card"><span>📁</span>Export Registry</a>
        <a href="#" class="card"><span>🧠</span>System Logs</a>
        <a href="#" class="card"><span>💾</span>Trigger Backup</a>
      </div>
    </div>

    <div class="section">
      <h2>📬 Notifications</h2>
      <div class="notifications">
        <ul>
          <li>✅ Proof submitted by ID 12345678</li>
          <li>⚠️ Failed match for ID 87654321</li>
          <li>📥 New pensioner added: John Dlamini</li>
          <li>💾 Backup completed successfully</li>
        </ul>
      </div>
    </div>

    <div class="section">
      <h2>📁 Document Center</h2>
      <div class="documents">
        <ul>
          <li><a href="#">📄 Pensioner Guidelines (PDF)</a></li>
          <li><a href="#">📘 Admin Manual</a></li>
          <li><a href="#">📑 Facial Recognition Policy</a></li>
          <li><a href="#">📝 System Changelog</a></li>
        </ul>
      </
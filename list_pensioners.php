<?php
session_start();
include("connection.php");
if ($_SESSION['role'] !== 'admin') {
  header("Location: login.php?error=Access denied");
  exit();
}

$result = $conn->query("SELECT * FROM pensioners");
?>
<h2>Registered Pensioners</h2>
<table border="1">
  <tr>
    <th>Name</th><th>ID</th><th>DOB</th><th>Phone</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['full_name']) ?></td>
    <td><?= htmlspecialchars($row['national_id']) ?></td>
    <td><?= htmlspecialchars($row['dob']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>

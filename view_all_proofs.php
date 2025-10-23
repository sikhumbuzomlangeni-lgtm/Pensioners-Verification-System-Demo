<?php
session_start();
include("connection.php");
if ($_SESSION['role'] !== 'admin') {
  header("Location: login.php?error=Access denied");
  exit();
}

$result = $conn->query("
  SELECT p.full_name, p.national_id, p.dob, p.phone, pl.selfie_path, pl.submitted_at
  FROM proof_of_life pl
  JOIN pensioners p ON p.national_id = pl.national_id
");
?>
<h2>Submitted Proofs</h2>
<table border="1">
  <tr>
    <th>Name</th><th>ID</th><th>DOB</th><th>Phone</th><th>Selfie</th><th>Submitted</th>
  </tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['full_name']) ?></td>
    <td><?= htmlspecialchars($row['national_id']) ?></td>
    <td><?= htmlspecialchars($row['dob']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><img src="<?= htmlspecialchars($row['selfie_path']) ?>" width="100"></td>
    <td><?= htmlspecialchars($row['submitted_at']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>

<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=RehabConnect", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $total = $pdo->query("SELECT COUNT(*) FROM appointmentrequests")->fetchColumn();
    $approved = $pdo->query("SELECT COUNT(*) FROM appointmentrequests WHERE status='approved'")->fetchColumn();
    $rejected = $pdo->query("SELECT COUNT(*) FROM appointmentrequests WHERE status='rejected'")->fetchColumn();

    $repeatStmt = $pdo->query("
        SELECT p.name, p.mobile, COUNT(a.id) AS visits
        FROM patients p
        JOIN appointmentrequests a ON p.patient_id = a.patient_id
        GROUP BY p.patient_id
        HAVING visits > 1
    ");
    $repeatPatients = $repeatStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Reports</title>
</head>
<body>
  <h2>Doctor Reports</h2>
  <p>Total Appointments: <?= $total ?></p>
  <p>Approved: <?= $approved ?></p>
  <p>Rejected: <?= $rejected ?></p>

  <h3>Repeat Patients</h3>
  <?php if ($repeatPatients): ?>
    <table border="1" cellpadding="8">
      <tr><th>Name</th><th>Mobile</th><th>Visits</th></tr>
      <?php foreach ($repeatPatients as $rp): ?>
        <tr>
          <td><?= htmlspecialchars($rp['name']) ?></td>
          <td><?= htmlspecialchars($rp['mobile']) ?></td>
          <td><?= $rp['visits'] ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p>No repeat patients yet.</p>
  <?php endif; ?>
</body>
</html>

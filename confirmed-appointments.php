<?php
$pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=rehabconnect", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->query("SELECT a.id, a.complaint, a.request_date, a.status, p.name, p.age, p.mobile
                     FROM appointmentrequests a
                     JOIN patients p ON a.patient_id=p.patient_id
                     WHERE a.status='approved'
                     ORDER BY a.request_date DESC");
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Confirmed Appointments</title>
  <style>
    body { font-family: Arial; background:#f4f6f9; padding:20px; }
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    th, td { padding:10px; border-bottom:1px solid #ddd; }
    th { background:green; color:white; }
  </style>
</head>
<body>
  <h2>Confirmed Appointments</h2>
  <p><a href="staff-dashboard.php">⬅ Back to Dashboard</a></p>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Age</th><th>Mobile</th><th>Complaint</th><th>Date</th>
    </tr>
    <?php foreach ($appointments as $appt): ?>
    <tr>
      <td><?= $appt['id'] ?></td>
      <td><?= htmlspecialchars($appt['name']) ?></td>
      <td><?= $appt['age'] ?></td>
      <td><?= htmlspecialchars($appt['mobile']) ?></td>
      <td><?= htmlspecialchars($appt['complaint']) ?></td>
      <td><?= $appt['request_date'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>

<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=RehabConnect", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("
        SELECT a.id, a.complaint, a.request_date,
               p.name, p.age, p.mobile
        FROM appointmentrequests a
        JOIN patients p ON a.patient_id = p.patient_id
        WHERE a.status = 'approved'
        ORDER BY a.request_date DESC
    ");
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Approved Appointments</title>
</head>
<body>
  <h2>Approved Appointments</h2>
  <a href="staff-dashboard.php">Back to Dashboard</a>
  <table border="1" cellpadding="8">
    <tr><th>ID</th><th>Name</th><th>Age</th><th>Mobile</th><th>Complaint</th><th>Date</th></tr>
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

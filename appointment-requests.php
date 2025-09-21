<?php
$pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=rehabconnect", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Approve/Reject
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    if (in_array($action, ['approved','rejected'])) {
        $stmt = $pdo->prepare("UPDATE appointmentrequests SET status=? WHERE id=?");
        $stmt->execute([$action, $id]);
        header("Location: appointment-requests.php");
        exit;
    }
}

// Fetch all requests
$stmt = $pdo->query("SELECT a.id, a.complaint, a.request_date, a.status, p.name, p.age, p.mobile
                     FROM appointmentrequests a
                     JOIN patients p ON a.patient_id=p.patient_id
                     ORDER BY a.request_date DESC");
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Appointment Requests</title>
  <style>
    body { font-family: Arial; background:#f4f6f9; padding:20px; }
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    th, td { padding:10px; border-bottom:1px solid #ddd; }
    th { background:#027cbe; color:white; }
    a.btn { padding:6px 12px; border-radius:5px; color:white; text-decoration:none; }
    .approve { background:green; }
    .reject { background:red; }
  </style>
</head>
<body>
  <h2>Appointment Requests</h2>
  <p><a href="staff-dashboard.php">⬅ Back to Dashboard</a></p>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Age</th><th>Mobile</th><th>Complaint</th><th>Date</th><th>Status</th><th>Actions</th>
    </tr>
    <?php foreach ($appointments as $appt): ?>
    <tr>
      <td><?= $appt['id'] ?></td>
      <td><?= htmlspecialchars($appt['name']) ?></td>
      <td><?= $appt['age'] ?></td>
      <td><?= htmlspecialchars($appt['mobile']) ?></td>
      <td><?= htmlspecialchars($appt['complaint']) ?></td>
      <td><?= $appt['request_date'] ?></td>
      <td><?= $appt['status'] ?></td>
      <td>
        <?php if ($appt['status'] === 'pending'): ?>
          <a href="?action=approved&id=<?= $appt['id'] ?>" class="btn approve">Approve</a>
          <a href="?action=rejected&id=<?= $appt['id'] ?>" class="btn reject">Reject</a>
        <?php else: ?>
          <em>No action</em>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>

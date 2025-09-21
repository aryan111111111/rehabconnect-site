<?php
$pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=rehabconnect", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$total = $pdo->query("SELECT COUNT(*) FROM appointmentrequests")->fetchColumn();
$confirmed = $pdo->query("SELECT COUNT(*) FROM appointmentrequests WHERE status='approved'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM appointmentrequests WHERE status='rejected'")->fetchColumn();
$repeat = $pdo->query("SELECT COUNT(*) FROM patients p 
                       WHERE (SELECT COUNT(*) FROM appointmentrequests a WHERE a.patient_id=p.patient_id AND a.status='approved') > 1")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Summary</title>
  <style>
    body { font-family: Arial; background:#f4f6f9; padding:20px; }
    .summary { background:#fff; padding:20px; border-radius:8px; max-width:400px; margin:auto; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align:center; color:#027cbe; }
    p { font-size:18px; }
  </style>
</head>
<body>
  <div class="summary">
    <h2>Summary</h2>
    <p>Total Requests: <b><?= $total ?></b></p>
    <p>Confirmed Appointments: <b><?= $confirmed ?></b></p>
    <p>Rejected Appointments: <b><?= $rejected ?></b></p>
    <p>Repeat Patients: <b><?= $repeat ?></b></p>
    <p><a href="staff-dashboard.php">⬅ Back to Dashboard</a></p>
  </div>
</body>
</html>

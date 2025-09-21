<?php
$pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=rehabconnect", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=today_appointments.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["ID","Name","Age","Mobile","Complaint","Date","Status"]);

$stmt = $pdo->query("SELECT a.id, p.name, p.age, p.mobile, a.complaint, a.request_date, a.status
                     FROM appointmentrequests a
                     JOIN patients p ON a.patient_id=p.patient_id
                     WHERE DATE(a.request_date) = CURDATE()");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);
exit;
?>

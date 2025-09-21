<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=rehabconnect", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = $_POST['name'] ?? '';
        $age = $_POST['age'] ?? '';
        $mobile = $_POST['mobile'] ?? '';
        $complaint = $_POST['complaint'] ?? '';

        // ✅ Step 1: Check if patient already exists by mobile
        $stmt = $pdo->prepare("SELECT patient_id FROM patients WHERE mobile = ?");
        $stmt->execute([$mobile]);
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($patient) {
            // ✅ Existing patient → reuse patient_id
            $patient_id = $patient['patient_id'];
        } else {
            // ❌ New patient → insert into patients table
            $stmt = $pdo->prepare("INSERT INTO patients (name, age, mobile) VALUES (?, ?, ?)");
            $stmt->execute([$name, $age, $mobile]);
            $patient_id = $pdo->lastInsertId();
        }

        // ✅ Step 2: Insert into appointmentrequests table
        $stmt = $pdo->prepare("
            INSERT INTO appointmentrequests (patient_id, complaint, request_date, status) 
            VALUES (?, ?, NOW(), 'pending')
        ");
        $stmt->execute([$patient_id, $complaint]);

        // Redirect back with success
        header("Location: appointment.php?status=success");
        exit();
    }

} catch (PDOException $e) {
    header("Location: appointment.php?status=error");
    exit();
}
?>

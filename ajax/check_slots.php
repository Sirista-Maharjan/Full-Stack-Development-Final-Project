<?php
require "../config/db.php";

$doctor = (int)($_GET['doctor_id'] ?? 0);
$date   = $_GET['appointment_date'] ?? '';
$time   = $_GET['appointment_time'] ?? '';

if ($doctor <= 0 || !$date || !$time) {
    echo "INVALID";
    exit;
}

$stmt = $pdo->prepare(
"SELECT COUNT(*) FROM appointments
 WHERE doctor_id=? AND appointment_date=? AND appointment_time=?"
);
$stmt->execute([$doctor, $date, $time]);

echo $stmt->fetchColumn() > 0 ? "NOT_AVAILABLE" : "AVAILABLE";

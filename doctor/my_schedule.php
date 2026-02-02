<?php
require "../config/db.php";
require "../includes/auth.php";
requireRole("doctor");

$stmt = $pdo->prepare(
"SELECT * FROM appointments WHERE doctor_id=?"
);
$stmt->execute([$_SESSION['user_id']]);

include "../includes/header.php";
?>

<a href="./dashboard.php" class="btn secondary small">Dashboard</a>
<h2>My Schedule</h2>
<table class="card">
	<tr>
		<th>Patient</th>
		<th>Date</th>
		<th>Time</th>
	</tr>
	<?php foreach ($stmt as $a): ?>
		<tr>
		<td><?= $a['patient_name'] ?></td>
		<td><?= $a['appointment_date'] ?></td>
		<td><?= $a['appointment_time'] ?></td>
		</tr>
	<?php endforeach; ?>
</table>
<?php include "../includes/footer.php"; ?>

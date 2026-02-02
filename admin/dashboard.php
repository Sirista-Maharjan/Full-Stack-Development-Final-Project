<?php
	require "../includes/auth.php";
	requireRole("admin");
	include "../includes/header.php";
?>
<section class="card">
	<h2>Admin Dashboard</h2>
	<a href="manage_appointment.php" class="btn">Manage Appointments</a>
</section>
<?php include "../includes/footer.php"; ?>

<?php
require "../includes/auth.php";
requireRole("patient");
include "../includes/header.php";
?>
<section class="card">
	<h2>Patient Dashboard</h2>
	<a href="book_appointment.php" class="btn">Book Appointment</a>
	<a href="my_appointment.php" class="btn secondary">My Appointments</a>
</section>
<?php include "../includes/footer.php"; ?>

<?php
require "../includes/auth.php";
requireRole("doctor");
include "../includes/header.php";
?>
<section> Dashboard</h2>
	<a href="my_schedule.php" class="btn">My Schedule</a>
</section>
<?php include "../includes/footer.php"; ?>

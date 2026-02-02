<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Clinic Appointment System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="header">
    <h1>Clinic Appointment System</h1>
    <p>Your trusted healthcare appointment platform</p>

    <nav class="nav">
        <a href="#home">Home</a>
        <a href="#about">About Us</a>
        <a href="#contact">Contact Us</a>

        <?php if (isset($_SESSION['role'])): ?>
            <a href="../<?= $_SESSION['role'] ?>/dashboard.php" class="btn small">Dashboard</a>
            <a href="logout.php" class="btn small danger">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn small">Login</a>
            <a href="register.php" class="btn small secondary">Register</a>
        <?php endif; ?>
    </nav>
</header>

<section id="home" class="card">
    <h2>Welcome</h2>
    <p>
        This Clinic Appointment System allows patients to book appointments online,
        doctors to view their schedules, and administrators to manage appointments efficiently.
    </p>
</section>

<section id="about" class="card">
    <h2>About Us</h2>
    <p>
        We are a digital healthcare solution designed to simplify appointment booking.
        Our system reduces waiting time, prevents double booking, and improves clinic workflow.
    </p>
</section>

<section id="contact" class="card">
    <h2>Contact Us</h2>
    <p>Email: clinic@example.com</p>
    <p>Phone: +91 98765 43210</p>
    <p>Address: City Hospital, Main Road</p>
</section>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> Clinic Appointment System</p>
</footer>

</body>
</html>

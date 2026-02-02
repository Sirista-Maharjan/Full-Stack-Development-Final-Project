<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Clinic Appointment System</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="header">
    <h1>Clinic Appointment System</h1>
    <?php if (isset($_SESSION['role'])): ?>
        <p>Logged in as <b><?= ucfirst($_SESSION['role']) ?></b></p>
        <a href="../public/logout.php" class="btn danger">Logout</a>
    <?php endif; ?>
</header>

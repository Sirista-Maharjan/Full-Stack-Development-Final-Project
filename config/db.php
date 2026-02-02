<?php
$host = "localhost";
$dbname = "np03cs4a240056";
$user = "np03cs4a240056";
$pass = "gFiVyH48pR";

// $host = "localhost";
// $dbname = "clinic_systems";
// $user = "root";
// $pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Database connection failed");
}

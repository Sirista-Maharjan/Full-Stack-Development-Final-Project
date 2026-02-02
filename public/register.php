<?php
require "../config/db.php";
require "../includes/csrf.php";

if (isset($_POST['register'])) {
    $pdo->prepare(
        "INSERT INTO patients (name,email,password)
         VALUES (?,?,?)"
    )->execute([
        $_POST['name'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT)
    ]);
    header("Location: login.php");
}
include "../includes/header.php";
?>

<form method="post" class="card form">
    <h2>Patient Registration</h2>

    <label for="name">Full Name</label>
    <input type="text" name="name" id="name" required>

    <label for="email">Email Address</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>

    <button type="submit" name="register" class="btn">Register</button>
    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">

    <p class="form-text">
        Already registered?
        <a href="login.php">Login here</a>
    </p>
</form>

<?php include "../includes/footer.php"; ?>

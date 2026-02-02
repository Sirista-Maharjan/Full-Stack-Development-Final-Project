<?php
require "../config/db.php";
require "../includes/csrf.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {

    // ✅ CSRF VALIDATION
    csrf_validate();

    $stmt = $pdo->prepare(
        "INSERT INTO doctors (name, email, specialization, password)
         VALUES (?,?,?,?)"
    );

    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['specialization'],
        password_hash($_POST['password'], PASSWORD_DEFAULT)
    ]);

    header("Location: login.php");
    exit;
}

include "../includes/header.php";
?>

<form method="post" class="card form">
    <h2>Doctor Registration</h2>

    <label for="name">Full Name</label>
    <input type="text" name="name" id="name" required>

    <label for="specialization">Specialization</label>
    <select name="specialization" id="specialization" required>
        <option value="">-- Select Specialization --</option>
        <option value="Cardiologist">Cardiologist</option>
        <option value="Gynecologist">Gynecologist</option>
        <option value="Physiologist">Physiologist</option>
        <option value="Nutritionist">Nutritionist</option>
        <option value="Dermatologist">Dermatologist</option>
    </select>

    <label for="email">Email Address</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>

    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">

    <button type="submit" name="register" class="btn">Register</button>

    <p class="form-text">
        Already registered?
        <a href="login.php">Login here</a>
    </p>
</form>

<?php include "../includes/footer.php"; ?>

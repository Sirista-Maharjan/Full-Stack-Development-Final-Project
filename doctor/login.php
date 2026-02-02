<?php
require "../config/db.php";
require "../includes/csrf.php";


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_POST['login'])) {
    $role = $_POST['role'];
    $table = $role . "s";
    $idcol = $role . "_id";

    $stmt = $pdo->prepare("SELECT * FROM $table WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $csrf_token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $csrf_token;
        $_SESSION['user_id'] = $user[$idcol];
        $_SESSION['role'] = $role;
        header("Location: ../$role/dashboard.php");
        exit;
    }
    $error = "Invalid email or password";
}
include "../includes/header.php";
?>

<form method="post" class="card form">
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
        <p class="alert"><?= $error ?></p>
    <?php endif; ?>

    <label for="role">Login As</label>
    <select name="role" id="role" required>
        <option value="patient">Patient</option>
        <option value="doctor">Doctor</option>
        <option value="admin">Admin</option>
    </select>

    <label for="email">Email Address</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>

    <button type="submit" name="login" class="btn">Login</button>

    <p class="form-text">
        Not registered yet?
        <a href="register.php">Create an account</a>
    </p>
</form>

<?php include "../includes/footer.php"; ?>

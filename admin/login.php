<?php
require "../config/db.php";
require "../includes/csrf.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['login'])) {
    csrf_validate(); 

    $table = "admins";
    $idcol = "admin_id";

    $stmt = $pdo->prepare("SELECT * FROM $table WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user[$idcol];
        $_SESSION['role'] = "admin";
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        header("Location: dashboard.php"); 
        exit;
    }

    $error = "Invalid email or password";
}

include "../includes/header.php";
?>

<form method="post" class="card form">
    <h2>Admin Login</h2>

    <?php if (!empty($error)): ?>
        <p class="alert"><?= $error ?></p>
    <?php endif; ?>

    <label for="email">Email Address</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>

    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">

    <button type="submit" name="login" class="btn">Login</button>
</form>

<?php include "../includes/footer.php"; ?>

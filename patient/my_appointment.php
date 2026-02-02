<?php
require "../config/db.php";
require "../includes/auth.php";
require "../includes/csrf.php";

requireRole("patient");

$pid = $_SESSION['user_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {

    csrf_validate();

    $stmt = $pdo->prepare(
        "DELETE FROM appointments
         WHERE appointment_id = ? AND patient_id = ?"
    );

    $stmt->execute([
        $_POST['id'],
        $pid
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    csrf_validate();

    $stmt = $pdo->prepare(
        "UPDATE appointments
         SET appointment_date = ?, appointment_time = ?
         WHERE appointment_id = ? AND patient_id = ?"
    );

    $stmt->execute([
        $_POST['date'],
        $_POST['time'],
        $_POST['id'],
        $pid
    ]);
}

$appointments = $pdo->prepare(
    "SELECT a.*, d.name AS doctor
     FROM appointments a
     JOIN doctors d ON a.doctor_id = d.doctor_id
     WHERE a.patient_id = ?"
);
$appointments->execute([$pid]);

include "../includes/header.php";
?>

<section class="card">
    <a href="dashboard.php" class="btn secondary small">⬅ Back to Dashboard</a>
    <h2>My Appointments</h2>

    <table>
        <tr>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
        </tr>

        <?php foreach ($appointments as $a): ?>
        <tr>
            <form method="post">
                <td><?= htmlspecialchars($a['doctor']) ?></td>

                <td>
                    <input type="date" name="date"
                           value="<?= htmlspecialchars($a['appointment_date']) ?>"
                           required>
                </td>

                <td>
                    <input type="time" name="time"
                           value="<?= htmlspecialchars($a['appointment_time']) ?>"
                           required>
                </td>

                <td>
                    <input type="hidden" name="id"
                           value="<?= $a['appointment_id'] ?>">

                    <input type="hidden" name="csrf_token"
                           value="<?= csrf_token(); ?>">

                    <button type="submit" name="update"
                            class="btn small">
                        Update
                    </button>

                    <button type="submit" name="delete"
                            class="btn danger small"
                            onclick="return confirm('Are you sure you want to delete this appointment?')">
                        Delete
                    </button>
                </td>
            </form>
        </tr>
        <?php endforeach; ?>
    </t

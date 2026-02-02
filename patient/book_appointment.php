<?php
require "../config/db.php";
require "../includes/auth.php";
require "../includes/csrf.php";
requireRole("patient");

$doctors = $pdo->query("SELECT * FROM doctors")->fetchAll();
include "../includes/header.php";
?>

<form method="post" class="card form">
    <h2>Book Appointment</h2>

    <label for="patient_name">Patient Name</label>
    <input type="text" name="patient_name" id="patient_name" required>

    <label for="age">Age</label>
    <input type="number" name="age" id="age" required>

    <label for="gender">Gender</label>
    <select name="gender" id="gender">
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>

    <label for="problem">Problem Description</label>
    <textarea name="problem" id="problem"></textarea>

    <label for="doctor">Select Doctor</label>
    <select name="doctor_id" id="doctor">
        <?php foreach ($doctors as $d): ?>
            <option value="<?= $d['doctor_id'] ?>"><?= $d['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <label for="date">Appointment Date</label>
    <input type="date" name="date" id="date" required>

    <label for="time">Appointment Time</label>
    <input type="time" name="time" id="time" required>

    <p id="slotStatus" class="slot-text"></p>
    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>"> 
    <button type="submit" name="book" class="btn">Book Appointment</button>
</form>
<a href="dashboard.php" class="btn secondary small">Back to Dashboard</a>

<?php
if (isset($_POST['book'])) {
    $pdo->prepare(
        "INSERT INTO appointments
        (patient_id,doctor_id,patient_name,age,gender,problem,appointment_date,appointment_time)
        VALUES (?,?,?,?,?,?,?,?)"
    )->execute([
        $_SESSION['user_id'],
        $_POST['doctor_id'],
        $_POST['patient_name'],
        $_POST['age'],
        $_POST['gender'],
        $_POST['problem'],
        $_POST['date'],
        $_POST['time']
    ]);
    header("Location: ./my_appointment.php");
    exit;
}
include "../includes/footer.php";

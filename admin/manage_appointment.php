<?php
require "../config/db.php";
require "../includes/auth.php";
require "../includes/csrf.php";
requireRole("admin");

/* Delete appointments */
if (isset($_POST['delete'])) {
    $pdo->prepare(
        "DELETE FROM appointments WHERE appointment_id=?"
    )->execute([$_POST['id']]);
}

/* Update appointments */
if (isset($_POST['update'])) {
    $pdo->prepare(
        "UPDATE appointments
         SET doctor_id=?, appointment_date=?, appointment_time=?
         WHERE appointment_id=?"
    )->execute([
        $_POST['doctor_id'],
        $_POST['date'],
        $_POST['time'],
        $_POST['id']
    ]);
}

/* Add appointments */
if (isset($_POST['add'])) {
    $pdo->prepare(
        "INSERT INTO appointments
        (patient_id,doctor_id,patient_name,age,gender,problem,appointment_date,appointment_time)
        VALUES (?,?,?,?,?,?,?,?)"
    )->execute([
        $_POST['patient_id'],
        $_POST['doctor_id'],
        $_POST['patient_name'],
        $_POST['age'],
        $_POST['gender'],
        $_POST['problem'],
        $_POST['date'],
        $_POST['time']
    ]);
}

$appointments = $pdo->query(
    "SELECT a.*, d.name doctor
     FROM appointments a
     JOIN doctors d ON a.doctor_id=d.doctor_id"
)->fetchAll();

$doctors = $pdo->query("SELECT * FROM doctors")->fetchAll();

include "../includes/header.php";
?>

<div class="card">
    <a href="dashboard.php" class="btn secondary small">Back to Dashboard</a>
    <h2>Manage Appointments</h2>

    <!-- ADD FORM -->
    <form method="post" class="form">
    <h3>Add Appointment</h3>

    <label>Patient ID</label>
    <input type="number" name="patient_id" required>

    <label>Patient Name</label>
    <input type="text" name="patient_name" required>

    <label>Age</label>
    <input type="number" name="age" required>

    <label>Gender</label>
    <select name="gender">
        <option>Male</option><option>Female</option><option>Other</option>
    </select>

    <label>Problem</label>
    <textarea name="problem"></textarea>

    <label>Doctor</label>
    <select name="doctor_id">
        <?php foreach ($doctors as $d): ?>
            <option value="<?= $d['doctor_id'] ?>"><?= $d['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <label>Date</label>
    <input type="date" name="date" required>

    <label>Time</label>
    <input type="time" name="time" required>

    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
    <button name="add" class="btn">Add Appointment</button>
    </form>
</div>

<section class="card">
    <h3>All Appointments</h3>
    <table>
        <tr>
            <th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Action</th>
        </tr>

    <?php foreach ($appointments as $a): ?>
        <tr>
            <form method="post">
                <td><?= $a['patient_name'] ?></td>
                <td>
                    <select name="doctor_id">
                        <?php foreach ($doctors as $d): ?>
                            <option value="<?= $d['doctor_id'] ?>" <?= $d['doctor_id']==$a['doctor_id']?'selected':'' ?>>
                                <?= $d['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <input type="date" name="date" value="<?= $a['appointment_date'] ?>">
                </td>
                <td>
                    <input type="time" name="time" value="<?= $a['appointment_time'] ?>">
                </td>
                <td>
                    <input type="hidden" name="id" value="<?= $a['appointment_id'] ?>">
                    <button name="update" class="btn small">Update</button>
                    <button name="delete" class="btn danger small" onclick="return confirm('Delete?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endforeach; ?>
    </table>
</section>

<?php include "../includes/footer.php"; ?>

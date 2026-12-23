<?php
require 'connect.php';
require 'layout.php';
require_role('Patient');

const OPENING_TIME = '12:00';
const CLOSING_TIME = '22:00';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorID = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $time24 = date('H:i', strtotime($time));

    if ($time24 < OPENING_TIME || $time24 > CLOSING_TIME) {
        $message = 'Appointment time must be between 12:00 PM and 10:00 PM.';
    } else {
        $clash = db_query(
            $conn,
            'SELECT AppointmentID FROM Appointments
             WHERE DoctorID = ? AND AppointmentDate = ? AND AppointmentTime = ?',
            [$doctorID, $date, $time]
        );

        if ($clash->num_rows > 0) {
            $message = 'The doctor already has an appointment at this time. Please choose a different time.';
        } else {
            db_query(
                $conn,
                "INSERT INTO Appointments (DoctorID, PatientID, AppointmentDate, AppointmentTime, Status)
                 VALUES (?, ?, ?, ?, 'Pending')",
                [$doctorID, $_SESSION['UserID'], $date, $time]
            );
            $message = 'Appointment created successfully!';
            $success = true;
        }
    }
}

$doctors = db_query($conn, "SELECT UserID, FirstName, LastName, Specialty FROM Users WHERE Role = 'Doctor'");

page_header('Create an appointment');
?>
        <?php if ($message): ?>
            <p class="notice <?= $success ? '' : 'notice-error' ?>" role="status"><?= e($message) ?></p>
        <?php endif; ?>

        <section class="panel">
            <form class="form" method="POST" action="appointments.php">
                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <?php foreach ($doctors as $doctor): ?>
                        <option value="<?= e($doctor['UserID']) ?>">
                            Dr. <?= e("{$doctor['FirstName']} {$doctor['LastName']} ({$doctor['Specialty']})") ?>
                        </option>
                    <?php endforeach; ?>
                    <?php if ($doctors->num_rows === 0): ?>
                        <option value="">No doctors available</option>
                    <?php endif; ?>
                </select>

                <label for="appointment_date">Date</label>
                <input type="date" id="appointment_date" name="appointment_date" required>

                <label for="appointment_time">Time (12:00 PM to 10:00 PM)</label>
                <input type="time" id="appointment_time" name="appointment_time" required>

                <button class="button" type="submit">Create appointment</button>
            </form>
        </section>
        <p><a href="patient.php">Back to your dashboard</a></p>
<?php
page_footer();

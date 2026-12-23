<?php
require 'connect.php';
require 'layout.php';
require_role('Doctor');

$doctor = db_query($conn, 'SELECT * FROM Users WHERE UserID = ?', [$_SESSION['UserID']])->fetch_assoc();
$appointments = db_query(
    $conn,
    'SELECT A.AppointmentDate, A.AppointmentTime, U.FirstName, U.LastName
     FROM Appointments A
     JOIN Users U ON A.PatientID = U.UserID
     WHERE A.DoctorID = ?',
    [$_SESSION['UserID']]
);

page_header('Doctor dashboard');
?>
        <section class="panel">
            <h2>Doctor information</h2>
            <?php if ($doctor): ?>
                <dl class="details">
                    <dt>Name</dt><dd><?= e($doctor['FirstName'] . ' ' . $doctor['LastName']) ?></dd>
                    <dt>Specialty</dt><dd><?= e($doctor['Specialty']) ?></dd>
                    <dt>Date of birth</dt><dd><?= e($doctor['DOB']) ?></dd>
                    <dt>Gender</dt><dd><?= e($doctor['Gender']) ?></dd>
                    <dt>Address</dt><dd><?= e($doctor['Address']) ?></dd>
                    <dt>Phone</dt><dd><?= e($doctor['Phone']) ?></dd>
                    <dt>Email</dt><dd><?= e($doctor['Email']) ?></dd>
                </dl>
            <?php else: ?>
                <p class="empty">No doctor information found.</p>
            <?php endif; ?>
        </section>

        <section class="panel">
            <h2>Appointments</h2>
            <?php if ($appointments->num_rows > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Patient</th><th>Date</th><th>Time</th></tr></thead>
                        <tbody>
                            <?php foreach ($appointments as $row): ?>
                                <tr>
                                    <td><?= e($row['FirstName'] . ' ' . $row['LastName']) ?></td>
                                    <td><?= e($row['AppointmentDate']) ?></td>
                                    <td><?= e($row['AppointmentTime']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty">No appointments found.</p>
            <?php endif; ?>
            <form action="clear_appointments.php" method="POST">
                <button class="button button-danger" type="submit">Clear all appointments</button>
            </form>
        </section>
<?php
page_footer();

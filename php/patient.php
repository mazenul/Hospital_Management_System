<?php
require 'connect.php';
require 'layout.php';
require_role('Patient');

$patientID = $_SESSION['UserID'];

$patient = db_query($conn, 'SELECT * FROM Users WHERE UserID = ?', [$patientID])->fetch_assoc();
$appointments = db_query(
    $conn,
    'SELECT A.AppointmentID, A.AppointmentDate, A.AppointmentTime, U.FirstName, U.LastName
     FROM Appointments A
     JOIN Users U ON A.DoctorID = U.UserID
     WHERE A.PatientID = ?',
    [$patientID]
);
$history = db_query(
    $conn,
    'SELECT T.TestName, H.Description, H.Date
     FROM PatientMedicalHistory H
     JOIN MedicalTests T ON H.TestID = T.TestID
     WHERE H.PatientID = ?',
    [$patientID]
);
$bills = db_query(
    $conn,
    'SELECT B.Amount, B.PaymentStatus, T.TestName
     FROM Bills B
     LEFT JOIN MedicalTests T ON B.TestID = T.TestID
     WHERE B.PatientID = ?',
    [$patientID]
)->fetch_all(MYSQLI_ASSOC);
$tests = db_query($conn, 'SELECT TestID, TestName FROM MedicalTests');

$unpaidBills = array_filter($bills, fn($bill) => $bill['PaymentStatus'] === 'Unpaid');
$totalDue = array_sum(array_column($unpaidBills, 'Amount'));

page_header('Patient dashboard');
?>
        <section class="panel">
            <h2>Your details</h2>
            <?php if ($patient): ?>
                <dl class="details">
                    <dt>Name</dt><dd><?= e($patient['FirstName'] . ' ' . $patient['LastName']) ?></dd>
                    <dt>Date of birth</dt><dd><?= e($patient['DOB']) ?></dd>
                    <dt>Gender</dt><dd><?= e($patient['Gender']) ?></dd>
                    <dt>Address</dt><dd><?= e($patient['Address']) ?></dd>
                    <dt>Phone</dt><dd><?= e($patient['Phone']) ?></dd>
                    <dt>Email</dt><dd><?= e($patient['Email']) ?></dd>
                </dl>
            <?php endif; ?>
        </section>

        <section class="panel">
            <h2>Appointments</h2>
            <?php if ($appointments->num_rows > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>ID</th><th>Date</th><th>Time</th><th>Doctor</th></tr></thead>
                        <tbody>
                            <?php foreach ($appointments as $row): ?>
                                <tr>
                                    <td><?= e($row['AppointmentID']) ?></td>
                                    <td><?= e($row['AppointmentDate']) ?></td>
                                    <td><?= e($row['AppointmentTime']) ?></td>
                                    <td>Dr. <?= e($row['FirstName'] . ' ' . $row['LastName']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty">No appointments found.</p>
            <?php endif; ?>
            <a class="button" href="appointments.php">Create appointment</a>
        </section>

        <section class="panel">
            <h2>Medical history</h2>
            <?php if ($history->num_rows > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Test</th><th>Description</th></tr></thead>
                        <tbody>
                            <?php foreach ($history as $row): ?>
                                <tr>
                                    <td><?= e($row['Date']) ?></td>
                                    <td><?= e($row['TestName']) ?></td>
                                    <td><?= e($row['Description']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty">No medical history found.</p>
            <?php endif; ?>

            <h3>Add a medical test</h3>
            <form class="form" action="add_medical_test.php" method="POST">
                <label for="testID">Test</label>
                <select id="testID" name="testID" required>
                    <?php foreach ($tests as $test): ?>
                        <option value="<?= e($test['TestID']) ?>"><?= e($test['TestName']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" required></textarea>

                <button class="button" type="submit">Add test</button>
            </form>
        </section>

        <section class="panel">
            <h2>Bills</h2>
            <?php if ($bills): ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Test</th><th class="number">Price (BDT)</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($bills as $bill): ?>
                                <tr>
                                    <td><?= e($bill['TestName']) ?></td>
                                    <td class="number"><?= e($bill['Amount']) ?></td>
                                    <td><?= e($bill['PaymentStatus']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty">No bills found.</p>
            <?php endif; ?>
            <p class="total">Total amount due: <strong>BDT <?= number_format($totalDue, 2) ?></strong></p>
            <?php if ($totalDue > 0): ?>
                <form action="reset_bill.php" method="POST">
                    <button class="button" type="submit">Pay bill</button>
                </form>
            <?php endif; ?>
        </section>
<?php
page_footer();

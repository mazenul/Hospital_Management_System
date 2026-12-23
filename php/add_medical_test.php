<?php
require 'connect.php';
require 'layout.php';
require_role('Patient');

$patientID = $_SESSION['UserID'];
$testID = $_POST['testID'];

db_query(
    $conn,
    'INSERT INTO PatientMedicalHistory (PatientID, TestID, Description, Date) VALUES (?, ?, ?, CURDATE())',
    [$patientID, $testID, $_POST['description']]
);

// Every test a patient adds creates an unpaid bill at the current price.
$test = db_query($conn, 'SELECT TestPrice FROM MedicalTests WHERE TestID = ?', [$testID])->fetch_assoc();
if ($test) {
    db_query(
        $conn,
        "INSERT INTO Bills (PatientID, TestID, Amount, PaymentStatus) VALUES (?, ?, ?, 'Unpaid')",
        [$patientID, $testID, $test['TestPrice']]
    );
}
header('Location: patient.php');

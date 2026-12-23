<?php
require 'connect.php';
require 'layout.php';
require_role('Patient');

db_query(
    $conn,
    "UPDATE Bills SET PaymentStatus = 'Paid', PaymentDate = CURDATE()
     WHERE PatientID = ? AND PaymentStatus = 'Unpaid'",
    [$_SESSION['UserID']]
);
header('Location: patient.php');

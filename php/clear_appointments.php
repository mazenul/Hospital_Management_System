<?php
require 'connect.php';
require 'layout.php';
require_role('Doctor');

db_query($conn, 'DELETE FROM Appointments WHERE DoctorID = ?', [$_SESSION['UserID']]);
header('Location: doctor.php');

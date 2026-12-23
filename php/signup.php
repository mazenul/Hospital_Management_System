<?php
require 'connect.php';
require 'layout.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/signup.html');
    exit();
}

// The form offers these two roles only. Administrators are created in the database.
if (!in_array($_POST['role'], ['Doctor', 'Patient'], true)) {
    message_page('Sign up failed', 'Please choose Doctor or Patient.', '../pages/signup.html', 'Back to sign up');
}

$existing = db_query($conn, 'SELECT UserID FROM Users WHERE Username = ?', [$_POST['username']]);
if ($existing->num_rows > 0) {
    message_page(
        'Username already exists',
        'Please choose a different username.',
        '../pages/signup.html',
        'Back to sign up'
    );
}

db_query(
    $conn,
    'INSERT INTO Users (Username, Password, Role, FirstName, LastName, DOB, Gender, Address, Phone, Email, Specialty)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
    [
        $_POST['username'],
        md5($_POST['password']),
        $_POST['role'],
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['dob'],
        $_POST['gender'],
        $_POST['address'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['specialty'],
    ]
);
header('Location: ../index.html');

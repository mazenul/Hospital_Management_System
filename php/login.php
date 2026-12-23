<?php
require 'connect.php';
require 'layout.php';
start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.html');
    exit();
}

$user = db_query(
    $conn,
    'SELECT UserID, Role FROM Users WHERE Username = ? AND Password = ?',
    [$_POST['username'], md5($_POST['password'])]
)->fetch_assoc();

if (!$user) {
    message_page('Sign in failed', 'Invalid username or password.', '../pages/login.html', 'Try again');
}

session_regenerate_id(true);
$_SESSION['UserID'] = $user['UserID'];
$_SESSION['Role'] = $user['Role'];
header('Location: ' . DASHBOARDS[$user['Role']]);

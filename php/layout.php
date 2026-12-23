<?php
/** Shared page header and footer, so every page has the same structure. */

/** The page each role opens after signing in. */
const DASHBOARDS = [
    'Admin'   => 'admin.php',
    'Doctor'  => 'doctor.php',
    'Patient' => 'patient.php',
];

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/** True when the visitor is signed in with the given role. */
function has_role(string $role): bool
{
    start_session();
    return isset($_SESSION['UserID']) && $_SESSION['Role'] === $role;
}

/** Stops with a clear message unless the visitor has the given role. */
function require_role(string $role): void
{
    if (has_role($role)) {
        return;
    }
    http_response_code(403);
    message_page('Unauthorized access', 'Please sign in with the right account to open this page.', '../pages/login.html', 'Sign in');
}

function page_header(string $title): void
{
    start_session();
    $signedIn = isset($_SESSION['UserID']);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | Friends Care Hospital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="../index.html">Friends Care Hospital</a>
        <nav class="site-nav" aria-label="Main">
            <a href="display_doctor.php">Doctors</a>
            <a href="medical_test.php">Medical tests</a>
            <a href="bloodbank.php">Blood bank</a>
            <a href="../pages/emergency.html">Emergency</a>
            <?php if ($signedIn): ?>
                <a href="<?= DASHBOARDS[$_SESSION['Role']] ?>">Dashboard</a>
                <form action="logout.php" method="POST">
                    <button class="button button-light" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a href="../pages/login.html">Sign in</a>
                <a class="button button-light" href="../pages/signup.html">Sign up</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="page">
        <h1><?= htmlspecialchars($title) ?></h1>
    <?php
}

function page_footer(): void
{
    ?>
    </main>
    <footer class="site-footer">
        <p>&copy; 2024 Three Friends Hospital. Student project for CSE 311, Database Management System.</p>
    </footer>
</body>
</html>
    <?php
}

/** Shows a message with one link, then ends the request. */
function message_page(string $title, string $message, string $link, string $linkText): void
{
    page_header($title);
    echo '<p>' . htmlspecialchars($message) . '</p>';
    echo '<p><a class="button" href="' . htmlspecialchars($link) . '">' . htmlspecialchars($linkText) . '</a></p>';
    page_footer();
    exit();
}

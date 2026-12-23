<?php
/**
 * Database connection and small shared helpers.
 * The defaults suit a standard XAMPP installation. Override them with
 * the DB_HOST, DB_USER, DB_PASSWORD and DB_NAME environment variables.
 */

// Report database errors as exceptions on every PHP 8 version.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(
        getenv('DB_HOST') ?: 'localhost',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASSWORD') ?: '',
        getenv('DB_NAME') ?: 'hospital'
    );
} catch (mysqli_sql_exception $exception) {
    die('Connection failed: ' . htmlspecialchars($exception->getMessage()));
}

/**
 * Runs a query with bound parameters, so user input can never change the SQL.
 * Returns a result set for SELECT, or true for other successful statements.
 */
function db_query(mysqli $conn, string $sql, array $params = [])
{
    $statement = $conn->prepare($sql);
    if ($params) {
        $statement->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $statement->execute();
    return $statement->get_result() ?: true;
}

/** Escapes a value for safe output in HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

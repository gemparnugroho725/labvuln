<?php
declare(strict_types=1);

// NOTE: This project is intended for LOCAL LAB ONLY.
// DB credentials are installed by install.sh for a local MariaDB/MySQL instance.

$DB_HOST = 'localhost';
$DB_NAME = 'lag_vulnlab';
$DB_USER = 'laguser';
$DB_PASS = 'lagpass123';

function db_connect(): mysqli
{
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;

    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if ($mysqli->connect_error) {
        http_response_code(500);
        die('Database connection failed.');
    }

    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // Defensive defaults for local-lab usage.
    // If you enable HTTPS, consider setting cookie_secure = 1.
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    // SameSite is not directly settable via ini on all versions; use session_set_cookie_params.
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => false,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function require_login(): void
{
    start_secure_session();
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


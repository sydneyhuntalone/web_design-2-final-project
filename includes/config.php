<?php
declare(strict_types=1);

/*
 * Project: Plan International Sierra Leone Portal
 * Student: Sydney Renner-Thomas
 * Programme: BSEM
 * Semester: 5
 * ID: 905005591
 * Year: 3
 */

$host = 'localhost';
$dbname = 'django_girls';
$dbUser = 'root';
$dbPassword = '';

$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

try {
    $pdo = new PDO(
        $dsn,
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

} catch (PDOException $exception) {

    error_log('Database connection failed: ' .
        $exception->getMessage()
    );

    http_response_code(500);

    exit(
        'Database connection failed. ' .
        'Please check includes/config.php and database.sql.'
    );
}

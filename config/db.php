<?php
require_once __DIR__.'/app.php';

$DB = null;

function db()
{
    global $DB;
    if ($DB instanceof PDO) return $DB;

    $host = '127.0.0.1';
    $dbname = 'attendance_db';
    $user = 'root';
    $pass = ''; // WAMP default; set your password if needed
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try {
        $DB = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $DB;
    } catch (PDOException $e) {
        require_once __DIR__.'/logger.php';
        log_error('DB_CONNECT', $e->getMessage());
        http_response_code(500);
        exit('Database connection error.');
    }
}

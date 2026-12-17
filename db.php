<?php
// Database connection + session bootstrap. Edit the credentials for your server.
$DB_HOST = 'localhost';
$DB_NAME = 'bookshelf';
$DB_USER = 'root';
$DB_PASS = '';   // XAMPP/WAMP default is empty

session_start();

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    die(json_encode(['error' => 'Database connection failed. Check db.php and import database.sql.']));
}

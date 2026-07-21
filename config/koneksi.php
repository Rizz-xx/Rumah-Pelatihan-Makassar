<?php
// config/koneksi.php
// Simple PDO connection template. Update the variables below with your DB credentials.
$DB_HOST = '127.0.0.1';
$DB_NAME = 'rumah_pelatihan';
$DB_USER = 'root';
$DB_PASS = '';
$DB_CHAR = 'utf8mb4';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHAR}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // In production, don't echo credentials or stack traces.
    exit('Database connection failed: ' . $e->getMessage());
}

return $pdo;
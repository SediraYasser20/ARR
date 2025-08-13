<?php
// Edit DB credentials below
$DB_HOST = '127.0.0.1';
$DB_NAME = 'sports_attendance';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    echo "DB connection failed: " . htmlspecialchars($e->getMessage());
    exit;
}

function h($s){ return htmlspecialchars($s, ENT_QUOTES); }
?>
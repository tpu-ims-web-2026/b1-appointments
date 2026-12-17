<?php
date_default_timezone_set('Europe/Istanbul');

$local = (($_SERVER['SERVER_NAME'] ?? '') === 'localhost' || ($_SERVER['SERVER_NAME'] ?? '') === '127.0.0.1');

$host = $local ? 'localhost' : 'sqlXXX.infinityfree.com';
$name = $local ? 'b1_appointments' : 'if0_12345678_b1_appointments';
$user = $local ? 'root' : 'if0_12345678';
$pass = $local ? '' : '***';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$name;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Database connection error.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
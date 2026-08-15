<?php
// Database connection for System 1 (Main CRUD Application)
$host = 'mysql';
$db   = 'finals_db';
$user = 'finals_user';
$pass = 'finals_pass';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Base URL of the System 2 microservice API (used for the dropdown)
define('SYSTEM2_API_URL', 'http://nginx:81/api/suppliers.php');

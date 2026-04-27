<?php

$charset = 'utf8mb4';
define('DB_HOST', 'mysql'); // Имя сервиса из docker-compose
define('DB_NAME', 'app_db');
define('DB_USER', 'root');
define('DB_PASS', 'root');
$opt = [
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $db = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS, $opt);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}


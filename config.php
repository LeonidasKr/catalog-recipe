<?php
// config.php — храните этот файл вне публичной папки или добавьте в .gitignore
session_start(); // для CSRF-токена
$DB_HOST = 'localhost';
$DB_NAME = 'task_manager';
$DB_USER = 'root';   // по умолчанию root
$DB_PASS = '';     

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

// Генерация CSRF токена
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
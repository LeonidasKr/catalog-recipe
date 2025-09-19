<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('CSRF token mismatch');
    }

    $id = (int)($_POST['id'] ?? 0);
    $status = (int)($_POST['status'] ?? 0);

    if ($id) {
        $stmt = $pdo->prepare('UPDATE recipes SET verified = :status WHERE id = :id');
        $stmt->execute([':status' => $status, ':id' => $id]);
    }
}

header('Location: index.php');
exit;

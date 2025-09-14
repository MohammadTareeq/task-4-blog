<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// ✅ Only admin can delete
requireRole(['admin']);

$pdo = get_pdo();
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=Post+deleted");
    exit;
} else {
    header("Location: index.php?msg=Invalid+request");
    exit;
}

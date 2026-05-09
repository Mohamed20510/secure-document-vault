<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) exit();

$id = $_GET['id'];
$uid = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Security Check: Only Owner or Admin can delete
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if ($doc && ($doc['user_id'] == $uid || $role === 'Admin')) {
    // 1. Delete physical encrypted file
    unlink("uploads/" . $doc['encrypted_name']);
    
    // 2. Delete database record
    $pdo->prepare("DELETE FROM documents WHERE id = ?")->execute([$id]);
    
    header("Location: dashboard.php?msg=deleted");
} else {
    die("Unauthorized Access Denied.");
}
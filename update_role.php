<?php
require_once 'config/db.php';
if ($_SESSION['role'] !== 'Admin') exit();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_POST['user_id'];
    $role = $_POST['new_role'];
    
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$role, $uid]);
    
    header("Location: dashboard.php?msg=role_updated");
    exit();
}
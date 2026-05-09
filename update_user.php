<?php
require_once 'config/db.php';

// RBAC Security: Only Admins can access this script
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    die("Unauthorized Access Denied.");
}

// 1. Handle Role Update (via POST form)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_role') {
    $uid = $_POST['user_id'];
    $role = $_POST['new_role'];
    
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$role, $uid]);
}

// 2. Handle Status Update (via GET buttons: Play/Pause/Stop)
if (isset($_GET['action']) && isset($_GET['uid'])) {
    $uid = $_GET['uid'];
    $action = $_GET['action'];
    
    // Prevent admin from locking themselves out
    if ($uid == $_SESSION['user_id']) {
        header("Location: dashboard.php");
        exit();
    }

    $new_status = 'Active';
    if ($action == 'pause') $new_status = 'Paused';
    if ($action == 'stop')  $new_status = 'Stopped';
    if ($action == 'activate') $new_status = 'Active';

    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $uid]);
}

header("Location: dashboard.php?msg=success");
exit();
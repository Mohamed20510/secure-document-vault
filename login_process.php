<?php
/**
 * SECURE DOCUMENT VAULT - AUTHENTICATION ENGINE
 * Implements: Bcrypt Verification, RBAC Status Control, and 2FA Logic.
 */
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Sanitize and Validate Input
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Requirement: Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: login.php?error=invalid_format");
        exit();
    }

    // 2. Fetch Identity from Database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // 3. Password Verification (Requirement #1: Bcrypt)
    if ($user && password_verify($password, $user['password_hash'])) {
        
        // --- 4. ACCOUNT STATUS GUARD (RBAC Implementation) ---
        // Even with a correct password, the Admin has total control over access.
        if ($user['status'] === 'Stopped') {
            header("Location: login.php?error=account_stopped");
            exit();
        }
        
        if ($user['status'] === 'Paused') {
            header("Location: login.php?error=account_paused");
            exit();
        }

        // --- 5. SECURE SESSION INITIALIZATION ---
        // SECURITY: Regenerate session ID to prevent Session Fixation attacks
        session_regenerate_id(true);

        // We use TEMPORARY session variables. 
        // The user is NOT fully logged in (user_id is not set) until 2FA is passed.
        $_SESSION['temp_user_id']  = $user['id'];
        $_SESSION['temp_username'] = $user['username'];
        $_SESSION['temp_role']     = $user['role'];

        // --- 6. TWO-FACTOR AUTHENTICATION ROUTING (Requirement: 2FA) ---
        if ($user['two_factor_enabled'] == 1) {
            // User has already scanned a QR code in the past -> Go to verify pin
            header("Location: verify_2fa.php");
        } else {
            // New User or 2FA not set -> Show them the QR code to scan
            header("Location: setup_2fa.php");
        }
        exit();

    } else {
        // 7. Authentication Failure
        // Generic error message to prevent account discovery by attackers
        header("Location: login.php?error=auth_failed");
        exit();
    }
} else {
    // Block direct URL access to this script
    header("Location: login.php");
    exit();
}
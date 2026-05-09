<?php
require_once 'config/db.php';

// Logic handling MUST happen before any HTML output
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $otp = $_POST['otp'];
    if (strlen($otp) == 6) {
        // Save to DB and enable 2FA
        $stmt = $pdo->prepare("UPDATE users SET two_factor_secret = ?, two_factor_enabled = 1 WHERE id = ?");
        $stmt->execute([$_SESSION['pending_secret'], $_SESSION['temp_user_id']]);

        // Login the user fully
        $_SESSION['user_id'] = $_SESSION['temp_user_id'];
        $_SESSION['username'] = $_SESSION['temp_username'];
        $_SESSION['role'] = $_SESSION['temp_role'];

        unset($_SESSION['temp_user_id'], $_SESSION['pending_secret']);
        
        header("Location: dashboard.php");
        exit();
    }
}
include 'includes/header.php'; 
?>

<div class="max-w-md mx-auto mt-20 p-10 bg-white dark:bg-slate-800 rounded-[3rem] shadow-2xl text-center border dark:border-slate-700">
    <h2 class="text-3xl font-black text-blue-600 mb-6 uppercase tracking-tighter">Verify 2FA</h2>
    <form method="POST" class="space-y-6">
        <input type="text" name="otp" placeholder="000000" maxlength="6" 
               class="w-full p-5 rounded-3xl border dark:bg-slate-900 text-center text-4xl font-black tracking-[0.4em] focus:ring-4 focus:ring-blue-500/20 outline-none" required autofocus>
        <button class="w-full bg-blue-600 text-white py-5 rounded-3xl font-black shadow-xl active:scale-95 transition">Verify Identity</button>
    </form>
</div>
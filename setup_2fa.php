<?php
include 'includes/header.php';

if (!isset($_SESSION['temp_user_id'])) {
    header("Location: login.php");
    exit();
}

// 1. Generate a strictly valid 16-char Base32 Secret
if (!isset($_SESSION['pending_secret'])) {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $secret = '';
    for ($i = 0; $i < 16; $i++) { $secret .= $chars[rand(0, 31)]; }
    $_SESSION['pending_secret'] = $secret;
} else {
    $secret = $_SESSION['pending_secret'];
}

$user = str_replace(' ', '', $_SESSION['temp_username']);
$issuer = "SecureVault";

// 2. Build the URL (No spaces allowed in the first part)
$otpauth = "otpauth://totp/$issuer:$user?secret=$secret&issuer=$issuer";
$qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($otpauth);
?>

<div class="max-w-md mx-auto mt-12 px-4">
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-2xl p-10 border dark:border-slate-700 text-center">
        <h2 class="text-3xl font-black text-blue-600 mb-6">Activate 2FA</h2>
        
        <div class="bg-white p-4 rounded-3xl inline-block shadow-inner mb-6 border">
            <img src="<?= $qrCodeUrl ?>" class="w-44 h-44" alt="QR Code">
        </div>

        <div class="bg-slate-50 dark:bg-slate-900 p-4 rounded-2xl mb-8">
            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Manual Setup Key</p>
            <code class="text-blue-500 font-mono font-bold"><?= $secret ?></code>
        </div>

        <form action="verify_2fa.php" method="POST" class="space-y-4">
            <input type="text" name="otp" placeholder="000000" maxlength="6" 
                   class="w-full p-4 rounded-2xl border dark:bg-slate-900 text-center text-3xl font-black tracking-[0.3em]" required autofocus>
            <button class="w-full bg-blue-600 text-white p-4 rounded-2xl font-bold shadow-lg">Verify & Login</button>
        </form>
    </div>
</div>
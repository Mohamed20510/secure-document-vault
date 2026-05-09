<?php 
// Standardized Header - Loads db.php and Session Security
include 'includes/header.php'; 

// 1. Redirect if already fully authenticated
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error_msg = "";
$success_msg = "";

// 2. Handle Feedback Messages
if (isset($_GET['error'])) {
    switch($_GET['error']) {
        case 'invalid_format': $error_msg = "The email address entered is not valid."; break;
        case 'auth_failed':   $error_msg = "Invalid email or security key."; break;
        case '2fa_failed':    $error_msg = "Verification code was incorrect."; break;
        case 'session_expired': $error_msg = "Session expired. Please log in again."; break;
        default: $error_msg = "An unexpected security error occurred.";
    }
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'success') $success_msg = "Identity created! Scan the QR code to finish setup.";
    if ($_GET['msg'] == 'loggedout') $success_msg = "Session terminated successfully.";
}
?>

<div class="max-w-md mx-auto mt-12 px-4 mb-20">
    <!-- Glassmorphism Card with 2.5rem rounding -->
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-2xl shadow-blue-500/10 border border-slate-100 dark:border-slate-700 p-10 backdrop-blur-sm bg-white/90 dark:bg-slate-800/90 transition-all duration-300">
        
        <!-- Header Branding -->
        <div class="text-center mb-10">
            <div class="inline-block p-4 bg-blue-50 dark:bg-blue-900/20 rounded-[1.5rem] mb-4 shadow-inner">
                <span class="text-4xl">🛡️</span>
            </div>
            <h2 class="text-3xl font-black tracking-tight bg-gradient-to-r from-blue-600 to-indigo-500 bg-clip-text text-transparent italic">Vault Access</h2>
            <p class="text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] mt-2">Secure Document System</p>
        </div>

        <!-- Alert Notifications -->
        <?php if($error_msg): ?>
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 text-red-700 dark:text-red-400 text-xs rounded-r-2xl animate-pulse">
                <span class="font-bold">SECURITY ALERT:</span> <?= $error_msg ?>
            </div>
        <?php endif; ?>

        <?php if($success_msg): ?>
            <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 text-green-700 dark:text-green-400 text-xs rounded-r-2xl">
                <span class="font-bold">NOTICE:</span> <?= $success_msg ?>
            </div>
        <?php endif; ?>

        <!-- Manual Login Form -->
        <form method="POST" action="login_process.php" class="space-y-5">
            <div>
                <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2 ml-2">Email Identity</label>
                <input type="email" name="email" 
                       class="w-full p-4 rounded-2xl border border-slate-200 dark:border-slate-700 dark:bg-slate-900/50 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none placeholder:text-slate-300" 
                       placeholder="vault@enterprise.com" required>
            </div>
            
            <div>
                <div class="flex justify-between mb-2 px-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Security Key</label>
                    <a href="#" class="text-[9px] font-bold text-blue-500 uppercase tracking-widest hover:text-blue-600 transition">Lost Key?</a>
                </div>
                <input type="password" name="password" 
                       class="w-full p-4 rounded-2xl border border-slate-200 dark:border-slate-700 dark:bg-slate-900/50 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none placeholder:text-slate-300" 
                       placeholder="••••••••" required>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-2xl font-bold text-lg shadow-lg shadow-blue-500/30 active:scale-95 transition-all duration-200">
                Unlock Vault
            </button>
        </form>

        <!-- Identity Providers Divider -->
        <div class="relative my-10 text-center">
            <hr class="border-slate-100 dark:border-slate-700">
            <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white dark:bg-slate-800 px-4 text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">
                External Identity
            </span>
        </div>

        <!-- Social Auth Buttons -->
        <div class="space-y-3">
            <!-- Google -->
            <a href="oauth_handler.php?provider=google" 
               class="flex items-center justify-center gap-3 border border-slate-200 dark:border-slate-700 p-3 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 transition active:scale-95 group">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 group-hover:scale-110 transition" alt="Google">
                <span class="text-[11px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-300">Sign in with Google</span>
            </a>

            <!-- Facebook -->
            <a href="oauth_handler.php?provider=facebook" 
               class="flex items-center justify-center gap-3 bg-[#1877F2] text-white p-3 rounded-2xl hover:opacity-90 transition active:scale-95 group">
                <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" class="w-5 brightness-0 invert group-hover:scale-110 transition" alt="Facebook">
                <span class="text-[11px] font-bold uppercase tracking-widest">Sign in with Facebook</span>
            </a>

            <!-- GitHub -->
            <a href="oauth_handler.php?provider=github" 
               class="flex items-center justify-center gap-3 bg-slate-900 text-white p-3 rounded-2xl hover:bg-black transition active:scale-95 group">
                <img src="https://www.svgrepo.com/show/512317/github-142.svg" class="w-5 invert group-hover:scale-110 transition" alt="GitHub">
                <span class="text-[11px] font-bold uppercase tracking-widest">Sign in with GitHub</span>
            </a>
        </div>

        <p class="text-center mt-10 text-slate-500 text-xs font-medium">
            New agent? <a href="register.php" class="text-blue-500 font-bold hover:underline decoration-2 underline-offset-4">Create Identity</a>
        </p>
    </div>
</div>
</body>
</html>
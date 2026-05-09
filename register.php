<?php 
/**
 * SECURE DOCUMENT VAULT - ENHANCED REGISTRATION
 * Implements: RBAC Selection, Password Policy, and Secure Hashing
 */
include 'includes/header.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // 1. Password Policy Enforcement (PDF Requirement #1)
    $uppercase = preg_match('@[A-Z]@', $password);
    $lowercase = preg_match('@[a-z]@', $password);
    $number    = preg_match('@[0-9]@', $password);

    // 2. Allowed Roles Validation (RBAC Security)
    $allowed_roles = ['Admin', 'Manager', 'User'];

    if (!$uppercase || !$lowercase || !$number || strlen($password) < 8) {
        $error = "Security Policy: Password must be 8+ characters with uppercase, lowercase, and numbers.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid identity format: Please enter a real email address.";
    } elseif (!in_array($role, $allowed_roles)) {
        $error = "Authorization Error: Invalid role selected.";
    } else {
        // 3. Secure Password Storage (Bcrypt)
        $hash = password_hash($password, PASSWORD_BCRYPT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hash, $role]);
            
            // Success: Redirect to login
            header("Location: login.php?msg=success");
            exit();
        } catch(Exception $e) { 
            $error = "Conflict: Username or Email already exists in the vault."; 
        }
    }
}
?>

<div class="max-w-md mx-auto mt-8 px-4 mb-20">
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-2xl shadow-blue-500/10 border border-slate-100 dark:border-slate-700 p-10 backdrop-blur-sm bg-white/90 dark:bg-slate-800/90 transition-all duration-300">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block p-3 bg-blue-100 dark:bg-blue-900/30 rounded-2xl mb-4">
                <span class="text-2xl">🔑</span>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight mb-2">Create Identity</h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm">Initialize your secure vault credentials.</p>
        </div>

        <!-- Error Alert -->
        <?php if($error): ?>
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 text-red-700 dark:text-red-400 text-xs rounded-r-xl leading-relaxed">
                <span class="font-bold uppercase">Denied:</span> <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Registration Form -->
        <form method="POST" class="space-y-4">
            <!-- Username -->
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Full Identity Name</label>
                <input type="text" name="username" 
                       class="w-full p-4 rounded-2xl border border-slate-200 dark:border-slate-700 dark:bg-slate-900/50 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition outline-none" 
                       placeholder="e.g. John Doe" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Secure Email Address</label>
                <input type="email" name="email" 
                       class="w-full p-4 rounded-2xl border border-slate-200 dark:border-slate-700 dark:bg-slate-900/50 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition outline-none" 
                       placeholder="name@company.com" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
            </div>

            <!-- Role Selection (Requirement #2) -->
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Authorization Level (RBAC)</label>
                <div class="relative">
                    <select name="role" 
                            class="w-full p-4 rounded-2xl border border-slate-200 dark:border-slate-700 dark:bg-slate-900/50 focus:ring-2 focus:ring-blue-500 outline-none appearance-none font-bold text-blue-600 dark:text-blue-400 cursor-pointer">
                        <option value="User">User (Standard Storage)</option>
                        <option value="Manager">Manager (Review & Verify)</option>
                        <option value="Admin">Administrator (User Mgmt)</option>
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">▼</div>
                </div>
            </div>
            
            <!-- Password -->
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Security Key</label>
                <input type="password" name="password" 
                       class="w-full p-4 rounded-2xl border border-slate-200 dark:border-slate-700 dark:bg-slate-900/50 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition outline-none" 
                       placeholder="••••••••" required>
                
                <!-- Policy Hint Box -->
                <div class="mt-3 p-3 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-100 dark:border-slate-800">
                    <ul class="text-[9px] font-bold text-slate-500 uppercase tracking-tighter space-y-1">
                        <li class="flex items-center gap-2">🛡️ Min 8 Characters</li>
                        <li class="flex items-center gap-2">🛡️ A-Z & a-z Required</li>
                        <li class="flex items-center gap-2">🛡️ Numeric Inclusion</li>
                    </ul>
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-2xl font-black text-lg shadow-lg shadow-blue-500/30 active:scale-95 transition-all mt-4 uppercase tracking-tighter">
                Register Identity
            </button>
        </form>

        <p class="text-center mt-8 text-slate-500 text-sm">
            Existing uploader? <a href="login.php" class="text-blue-500 font-bold hover:underline">Sign In</a>
        </p>
    </div>

    <!-- Security Badges -->
    <div class="flex justify-center gap-6 mt-10 opacity-30 grayscale hover:grayscale-0 transition-all duration-500">
        <img src="https://www.svgrepo.com/show/303229/aes-logo.svg" class="h-6" title="AES-256-CBC">
        <img src="https://www.svgrepo.com/show/354313/sha-2.svg" class="h-6" title="SHA-256 Integrity">
        <img src="https://www.svgrepo.com/show/443314/ssl.svg" class="h-6" title="TLS Protected">
    </div>
</div>

</body>
</html>
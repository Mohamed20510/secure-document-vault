<?php
/**
 * SECURE DOCUMENT VAULT - CENTRAL CONFIGURATION
 * Integrated with: AES-256, RSA Signatures, Multi-Provider OAuth, 2FA, and RBAC Status Control.
 */

// 1. GLOBAL OUTPUT BUFFERING (Fixes: "Headers already sent" errors)
ob_start();

// 2. SECURE SESSION MANAGEMENT
if (session_status() === PHP_SESSION_NONE) {
    // Protect against XSS/Session Hijacking
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    
    // Only enforce secure cookies if HTTPS is detected
    if (isset($_SERVER['HTTPS']) && ($_SERVER['HTTPS'] === 'on' || $_SERVER['HTTPS'] === 1)) {
        ini_set('session.cookie_secure', 1);
    }
    
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// 3. DATABASE CONNECTION (PDO)
$host = 'localhost'; 
$db   = 'secure_vault'; 
$user = 'root'; 
$pass = ''; 

try {
    if (!isset($pdo)) {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }
} catch (PDOException $e) { 
    die("CRITICAL SECURITY ERROR: Database connection failed."); 
}

// 4. SAFE CONSTANT DEFINITIONS (Fixes: "Constant already defined" warnings)
function safe_define($name, $value) {
    if (!defined($name)) {
        define($name, $value);
    }
}

// Application Metadata
safe_define('APP_NAME', 'SecureVault Pro');
safe_define('REDIRECT_URI', 'https://localhost/secure-vault/oauth_handler.php');

// Cryptographic Keys (PDF Requirement 4 & 5)
safe_define('AES_KEY', 'vAULT_sECURE_kEY_32_cHARS_lONG!!'); // Exactly 32 chars for AES-256
safe_define('JWT_SECRET', 'sUPER_sECRET_jwt_tOKEN_kEY_2026');

// REAL GOOGLE OAUTH KEYS
safe_define('G_CLIENT_ID', '290500487981-g69vm5hb8ts58sedsvhngj17c3ooa0ub.apps.googleusercontent.com');
safe_define('G_CLIENT_SECRET', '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');

// REAL FACEBOOK OAUTH KEYS
safe_define('FB_APP_ID', '2232155417321127');
safe_define('FB_APP_SECRET', 'ad482ffdfa0d15f6f9f5c82e6d215db8');

// REAL GITHUB OAUTH KEYS
safe_define('GH_CLIENT_ID', 'Ov23li9y8Np1bLQ7raXp');
safe_define('GH_CLIENT_SECRET', '1ba2c3576245fa536d5422d6a033fec6c931106d');

// 5. ERROR REPORTING (Set to 0 for the final delivery to professor)
error_reporting(E_ALL); 
ini_set('display_errors', 1);
?>
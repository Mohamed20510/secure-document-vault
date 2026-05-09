<?php
/**
 * SECURE DOCUMENT VAULT - MULTI-PROVIDER OAUTH HANDLER
 * Integrated with forced re-authentication and 2FA Verification
 */
require_once 'config/db.php';

// --- PART 1: REDIRECT TO PROVIDER (FORCED ACCOUNT SELECTION) ---
if (isset($_GET['provider']) && !isset($_GET['code'])) {
    $p = $_GET['provider'];
    $_SESSION['oauth_provider'] = $p;

    if ($p == 'google') {
        // prompt=select_account forces the Google Account Picker
        $url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
            'client_id'     => G_CLIENT_ID,
            'redirect_uri'  => REDIRECT_URI,
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'prompt'        => 'select_account' 
        ]);
    } elseif ($p == 'facebook') {
        // auth_type=reauthenticate forces Facebook to ask for credentials again
        $url = "https://www.facebook.com/v12.0/dialog/oauth?" . http_build_query([
            'client_id'     => FB_APP_ID,
            'redirect_uri'  => REDIRECT_URI,
            'scope'         => 'email',
            'auth_type'     => 'reauthenticate' 
        ]);
    } elseif ($p == 'github') {
        // prompt=login forces GitHub to ask for login details
        $url = "https://github.com/login/oauth/authorize?" . http_build_query([
            'client_id'     => GH_CLIENT_ID,
            'redirect_uri'  => REDIRECT_URI,
            'scope'         => 'user:email',
            'prompt'        => 'login' 
        ]);
    }
    header("Location: $url");
    exit();
}

// --- PART 2: CALLBACK HANDLING & 2FA REDIRECTION ---
if (isset($_GET['code'])) {
    $code = $_GET['code'];
    $p = $_SESSION['oauth_provider'] ?? '';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bypass local SSL issues

    // Exchange Code for Access Token
    if ($p == 'google') {
        curl_setopt($ch, CURLOPT_URL, "https://oauth2.googleapis.com/token");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'code'          => $code,
            'client_id'     => G_CLIENT_ID,
            'client_secret' => G_CLIENT_SECRET,
            'redirect_uri'  => REDIRECT_URI,
            'grant_type'    => 'authorization_code'
        ]));
    } elseif ($p == 'facebook') {
        $url = "https://graph.facebook.com/v12.0/oauth/access_token?" . http_build_query([
            'client_id'     => FB_APP_ID,
            'redirect_uri'  => REDIRECT_URI,
            'client_secret' => FB_APP_SECRET,
            'code'          => $code
        ]);
        curl_setopt($ch, CURLOPT_URL, $url);
    } elseif ($p == 'github') {
        curl_setopt($ch, CURLOPT_URL, "https://github.com/login/oauth/access_token");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'client_id'     => GH_CLIENT_ID,
            'client_secret' => GH_CLIENT_SECRET,
            'code'          => $code,
            'redirect_uri'  => REDIRECT_URI
        ]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
    }

    $res = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if (isset($res['access_token'])) {
        $token = $res['access_token'];

        // Fetch Profile Data
        if ($p == 'google') {
            $info = json_decode(file_get_contents("https://www.googleapis.com/oauth2/v3/userinfo?access_token=$token"), true);
            $email = $info['email']; $name = $info['name'];
        } elseif ($p == 'facebook') {
            $info = json_decode(file_get_contents("https://graph.facebook.com/me?fields=name,email&access_token=$token"), true);
            $email = $info['email']; $name = $info['name'];
        } elseif ($p == 'github') {
            $opts = ['http' => ['header' => ["User-Agent: PHP", "Authorization: token $token"]]];
            $info = json_decode(file_get_contents("https://api.github.com/user", false, stream_context_create($opts)), true);
            $email = $info['email'] ?? ($info['login'] . "@github.com"); 
            $name = $info['name'] ?? $info['login'];
        }

        // --- IDENTITY MANAGEMENT ---
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $db_user = $stmt->fetch();

        if (!$db_user) {
            // Register new OAuth user
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, 'OAUTH_ACCOUNT', 'User')");
            $stmt->execute([$name, $email]);
            $userId = $pdo->lastInsertId();
            $twoFactorEnabled = 0;
        } else {
            $userId = $db_user['id'];
            $name = $db_user['username'];
            $twoFactorEnabled = $db_user['two_factor_enabled'];
        }

        // --- ENFORCE 2FA STAGE ---
        // We set temporary session variables. Full access is only granted after 2FA.
        $_SESSION['temp_user_id']  = $userId;
        $_SESSION['temp_username'] = $name;
        $_SESSION['temp_role']     = $db_user['role'] ?? 'User';

        if ($twoFactorEnabled == 1) {
            // User already has a QR code linked -> Go to verify pin
            header("Location: verify_2fa.php");
        } else {
            // First time login -> Go to scan QR code
            header("Location: setup_2fa.php");
        }
        exit();
    } else {
        die("Authentication Failed. Response: " . json_encode($res));
    }
}
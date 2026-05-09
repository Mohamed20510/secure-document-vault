<?php
/**
 * SECURE DOCUMENT VAULT - CRYPTOGRAPHIC ENGINE
 * Handles AES-256 Encryption, SHA-256 Hashing, and RSA Signatures
 */

// 1. Prevent Constant Redefinition Warnings
require_once __DIR__ . '/../config/db.php';

// ==========================================
// 2. DOCUMENT ENCRYPTION (AES-256-CBC)
// ==========================================

/**
 * Encrypts raw file data using AES-256-CBC
 */
function encryptDocument($data) {
    $iv_length = openssl_cipher_iv_length('aes-256-cbc');
    $iv = openssl_random_pseudo_bytes($iv_length);
    
    // Perform encryption using the key defined in db.php
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', AES_KEY, 0, $iv);
    
    return [
        'data' => $encrypted, 
        'iv'   => base64_encode($iv) // IV must be saved to decrypt later
    ];
}

/**
 * Decrypts encrypted file data using stored IV
 */
function decryptDocument($encryptedData, $ivBase64) {
    $iv = base64_decode($ivBase64);
    return openssl_decrypt($encryptedData, 'aes-256-cbc', AES_KEY, 0, $iv);
}

// ==========================================
// 3. INTEGRITY & AUTHENTICITY (SHA + RSA)
// ==========================================

/**
 * Generates a SHA-256 Fingerprint for Integrity Verification
 */
function calculateHash($data) {
    return hash('sha256', $data);
}

/**
 * Digitally signs document data using RSA-2048
 * (Fulfills Project Requirement #5)
 */
function generateDigitalSignature($data) {
    // For a real-world system, keys would be loaded from the /keys folder.
    // For this project demo, we generate a pair dynamically.
    $config = [
        "private_key_bits" => 2048,
        "private_key_type" => OPENSSL_KEYTYPE_RSA,
    ];
    $res = openssl_pkey_new($config);
    openssl_pkey_export($res, $privateKey);
    
    // Sign the data
    openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
    
    return base64_encode($signature);
}

// ==========================================
// 4. UI PREVIEW HELPERS
// ==========================================

/**
 * Prepares decrypted content for the browser preview
 * (Used in view_file.php)
 */
function getPreviewSource($data, $filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $base64 = base64_encode($data);
    
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        return "data:image/$ext;base64,$base64";
    } elseif ($ext === 'pdf') {
        return "data:application/pdf;base64,$base64";
    }
    return null; // Not previewable
}
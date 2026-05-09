<?php
/**
 * SECURE DOCUMENT VAULT - UPLOAD PROCESSOR
 * Implements: AES-256 Encryption, SHA-256 Hashing, RSA Signatures, and Validation.
 */
require_once 'includes/security.php'; // This includes db.php and all crypto functions

// 1. Session Authentication Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['doc'])) {
    $file = $_FILES['doc'];
    
    // --- 2. VALIDATION (PDF Requirement Page 2) ---
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'txt'];
    $file_info = pathinfo($file['name']);
    $extension = strtolower($file_info['extension']);
    $max_file_size = 10 * 1024 * 1024; // 10MB Security Limit

    // Check File Type
    if (!in_array($extension, $allowed_extensions)) {
        die("<div style='font-family:sans-serif; text-align:center; padding:50px;'>
                <h1 style='color:red;'>Access Denied</h1>
                <p>File type not permitted for security reasons.</p>
                <a href='dashboard.php'>Return to Dashboard</a>
             </div>");
    }

    // Check File Size
    if ($file['size'] > $max_file_size) {
        die("Error: File exceeds the 10MB maximum limit.");
    }

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Error: File upload failed with code " . $file['error']);
    }

    // 3. Extract Raw Binary Data
    $raw_data = file_get_contents($file['tmp_name']);

    // --- 4. INTEGRITY: GENERATE SHA-256 HASH (PDF Requirement 5) ---
    $file_hash = calculateHash($raw_data);

    // --- 5. AUTHENTICITY: GENERATE DIGITAL SIGNATURE (PDF Requirement 5) ---
    $digital_signature = generateDigitalSignature($raw_data);

    // --- 6. CONFIDENTIALITY: AES-256 ENCRYPTION (PDF Requirement 4) ---
    $encryption_result = encryptDocument($raw_data);
    $encrypted_content = $encryption_result['data'];
    $iv = $encryption_result['iv'];

    // 7. Secure Filename Generation
    $secure_storage_name = time() . "_" . bin2hex(random_bytes(8)) . ".enc";
    
    // Ensure storage directory exists
    if (!is_dir('uploads')) {
        mkdir('uploads', 0775, true);
    }

    // 8. Save Encrypted Binary to Disk
    file_put_contents("uploads/" . $secure_storage_name, $encrypted_content);

    // --- 9. DATABASE PERSISTENCE ---
    try {
        $stmt = $pdo->prepare("INSERT INTO documents 
            (user_id, file_name, encrypted_name, file_hash, signature, iv) 
            VALUES (?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $_SESSION['user_id'], 
            $file['name'], 
            $secure_storage_name, 
            $file_hash, 
            $digital_signature, 
            $iv // The Base64 encoded IV from encryptDocument()
        ]);

        header("Location: dashboard.php?upload=success");
        exit();
        
    } catch (PDOException $e) {
        // Log error and clean up physical file if database fails
        unlink("uploads/" . $secure_storage_name);
        die("Security Error: Failed to log document metadata.");
    }
} else {
    header("Location: dashboard.php");
    exit();
}
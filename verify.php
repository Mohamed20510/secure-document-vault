<?php
include 'includes/header.php';
require 'config/db.php';
require 'includes/security.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

$encData = file_get_contents("uploads/" . $doc['encrypted_name']);
$decrypted = decryptFile($encData, $doc['iv']);
$currentHash = hash('sha256', $decrypted);

$is_valid = ($currentHash === $doc['file_hash']);
?>
<div class="max-w-md mx-auto mt-20 p-10 bg-white dark:bg-slate-800 rounded-3xl text-center shadow-2xl">
    <div class="<?= $is_valid ? 'text-green-500' : 'text-red-500' ?> text-6xl mb-4">
        <?= $is_valid ? '✅' : '❌' ?>
    </div>
    <h2 class="text-2xl font-bold mb-2"><?= $is_valid ? 'Integrity Verified' : 'Integrity Failed' ?></h2>
    <p class="text-slate-500">The SHA-256 hash matches the database record. This document has not been tampered with.</p>
    <a href="dashboard.php" class="inline-block mt-6 text-blue-500">Back to Dashboard</a>
</div>
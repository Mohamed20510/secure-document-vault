<?php
include 'includes/header.php';
require_once 'includes/security.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$doc = $stmt->fetch();

if (!$doc) die("Document not found.");

// 1. Decrypt the file
$filePath = "uploads/" . $doc['encrypted_name'];
$data = decryptDocument(file_get_contents($filePath), $doc['iv']);

// 2. Recalculate hash
$currentHash = calculateHash($data);

// 3. Compare with database
$is_intact = ($currentHash === $doc['file_hash']);
?>

<div class="max-w-md mx-auto mt-20 p-12 bg-white dark:bg-slate-800 rounded-[3rem] shadow-2xl text-center border dark:border-slate-700">
    <div class="w-24 h-24 <?= $is_intact ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' ?> rounded-full flex items-center justify-center text-5xl mx-auto mb-6 shadow-inner">
        <?= $is_intact ? '✓' : '✗' ?>
    </div>

    <h2 class="text-3xl font-black mb-2"><?= $is_intact ? 'Verified!' : 'Tampered!' ?></h2>
    <p class="text-slate-500 mb-8 leading-relaxed">
        <?= $is_intact 
            ? "The SHA-256 fingerprint matches the database. This file is authentic and has not been modified." 
            : "Warning! The current file hash does not match our records. This file may have been tampered with." ?>
    </p>

    <div class="space-y-3">
        <div class="text-left p-4 bg-slate-50 dark:bg-slate-900 rounded-2xl border dark:border-slate-700">
            <p class="text-[9px] font-black text-slate-400 uppercase">Original Hash</p>
            <code class="text-[10px] break-all"><?= $doc['file_hash'] ?></code>
        </div>
        <div class="text-left p-4 bg-slate-50 dark:bg-slate-900 rounded-2xl border dark:border-slate-700">
            <p class="text-[9px] font-black text-slate-400 uppercase">Computed Hash</p>
            <code class="text-[10px] break-all <?= $is_intact ? 'text-green-500' : 'text-red-500 font-bold' ?>"><?= $currentHash ?></code>
        </div>
    </div>

    <a href="dashboard.php" class="block mt-10 bg-blue-600 text-white py-4 rounded-2xl font-black shadow-lg">Return to Dashboard</a>
</div>
<?php 
include 'includes/header.php'; 
require_once 'includes/security.php'; 

if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$doc = $stmt->fetch();

if (!$doc) die("Access Denied.");

// Decrypt file content for preview
$filePath = "uploads/" . $doc['encrypted_name'];
$encryptedContent = file_get_contents($filePath);
$decryptedContent = decryptDocument($encryptedContent, $doc['iv']);

// Get file extension to decide how to show it
$ext = strtolower(pathinfo($doc['file_name'], PATHINFO_EXTENSION));
$base64 = base64_encode($decryptedContent);
?>

<div class="max-w-4xl mx-auto mt-12 px-4 mb-20">
    <div class="bg-white dark:bg-slate-800 rounded-[3rem] shadow-2xl p-10 border dark:border-slate-700">
        
        <div class="text-center mb-10">
            <h2 class="text-2xl font-black truncate px-10"><?= htmlspecialchars($doc['file_name']) ?></h2>
            <p class="text-green-500 font-bold text-[10px] uppercase tracking-widest mt-2">✓ Decrypted in memory</p>
        </div>

        <!-- PREVIEW SECTION -->
        <div class="bg-slate-100 dark:bg-slate-900 rounded-[2rem] p-4 mb-10 min-h-[300px] flex items-center justify-center overflow-hidden border dark:border-slate-700">
            <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                <img src="data:image/<?= $ext ?>;base64,<?= $base64 ?>" class="max-h-[500px] rounded-xl shadow-lg">
            <?php elseif ($ext === 'pdf'): ?>
                <embed src="data:application/pdf;base64,<?= $base64 ?>" type="application/pdf" width="100%" height="600px" class="rounded-xl">
            <?php else: ?>
                <div class="text-center p-20">
                    <span class="text-6xl mb-4 block">📄</span>
                    <p class="text-slate-400 italic">Preview not available for .<?= $ext ?> files.<br>Please download to view.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- SECURITY METADATA -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-6 bg-slate-50 dark:bg-slate-800/50 rounded-3xl border dark:border-slate-700">
                <p class="text-[10px] font-black text-slate-400 uppercase mb-2">SHA-256 Hash</p>
                <code class="text-[11px] font-mono text-blue-500 break-all"><?= $doc['file_hash'] ?></code>
            </div>
            <div class="p-6 bg-slate-50 dark:bg-slate-800/50 rounded-3xl border dark:border-slate-700">
                <p class="text-[10px] font-black text-slate-400 uppercase mb-2">Algorithm & IV</p>
                <p class="text-sm font-bold">AES-256-CBC</p>
                <p class="text-[9px] font-mono text-slate-400 truncate mt-1"><?= $doc['iv'] ?></p>
            </div>
        </div>

        <div class="mt-10 flex gap-4">
            <a href="verify_integrity.php?id=<?= $doc['id'] ?>" class="flex-1 bg-green-500 text-white text-center py-4 rounded-2xl font-black shadow-lg shadow-green-500/20 active:scale-95 transition">Verify Integrity</a>
            <a href="dashboard.php" class="flex-1 border dark:border-slate-700 text-center py-4 rounded-2xl font-black active:scale-95 transition">Back</a>
        </div>
    </div>
</div>
<?php 
/**
 * SECURE DOCUMENT VAULT - UNIFIED RBAC DASHBOARD
 * Implements: Administrative Controls, Manager Audits, and User Vaults.
 */
include 'includes/header.php'; 

// 1. Session & Auth Guard
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$uid  = $_SESSION['user_id'];

// 2. DATA ORCHESTRATION (Logic before UI)
if ($role === 'Admin') {
    // Identity Control Data
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $fileCount = $pdo->query("SELECT COUNT(*) FROM documents")->fetchColumn();
    $allUsers  = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
} elseif ($role === 'Manager') {
    // Global Audit Data: See everything
    $stmt = $pdo->query("SELECT documents.*, users.username FROM documents JOIN users ON documents.user_id = users.id ORDER BY uploaded_at DESC");
    $docs = $stmt->fetchAll();
} else {
    // Personal Vault Data: Own files only
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE user_id = ? ORDER BY uploaded_at DESC");
    $stmt->execute([$uid]);
    $docs = $stmt->fetchAll();
}
?>

<div class="max-w-7xl mx-auto px-6 py-10">
    
    <!-- ================= 1. WELCOME HERO & SECURITY ARCHITECTURE ================= -->
    <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 dark:from-blue-600 dark:via-indigo-700 dark:to-slate-900 rounded-[3rem] p-12 mb-12 shadow-2xl text-white">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-10">
            <div class="text-center md:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/10 rounded-full border border-white/20 mb-6 backdrop-blur-md">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em]"><?= $role ?> Authorization Active</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-black tracking-tighter italic mb-4">Vault Console</h1>
                <p class="text-blue-100 text-lg max-w-2xl opacity-90 leading-relaxed font-medium">
                    <?php 
                        if($role == 'Admin') echo "Master Administrative access granted. You are authorized to manage system identities, modify RBAC roles, and suspend account access.";
                        elseif($role == 'Manager') echo "Audit clearance granted. Authorized to review system-wide metadata and verify SHA-256 integrity signatures.";
                        else echo "Your personal encrypted vault is online. All uploads are processed via AES-256-CBC with unique RSA-2048 digital signatures.";
                    ?>
                </p>
            </div>
            
            <?php if($role !== 'Manager'): ?>
            <button onclick="document.getElementById('upMod').classList.remove('hidden')" 
                    class="bg-white text-blue-800 px-10 py-5 rounded-[2rem] font-black text-lg shadow-2xl hover:scale-105 active:scale-95 transition-all whitespace-nowrap">
                + SECURE UPLOAD
            </button>
            <?php endif; ?>
        </div>
        <!-- Background element -->
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-blue-500/20 rounded-full blur-[100px]"></div>
    </div>

    <!-- ================= 2. ROLE-SPECIFIC VIEWS ================= -->

    <?php if($role === 'Admin'): ?>
        <!-- ADMIN: IDENTITY & STATUS MANAGEMENT -->
        <div class="flex justify-between items-center mb-8 px-4">
            <h2 class="text-2xl font-black uppercase tracking-tighter italic">Identity Management</h2>
            <div class="px-6 py-2 bg-slate-100 dark:bg-slate-800 rounded-2xl border dark:border-slate-700 text-xs font-bold uppercase tracking-widest text-slate-500">
                Total Registrations: <?= $userCount ?>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-800/50 rounded-[3rem] shadow-2xl border dark:border-slate-700 overflow-hidden backdrop-blur-xl">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] font-black uppercase text-slate-400">
                    <tr>
                        <th class="px-8 py-6">User Identity</th>
                        <th class="px-8 py-6">RBAC / Status</th>
                        <th class="px-8 py-6 text-right">Access Control</th>
                    </tr>
                </thead>
                <tbody class="divide-y dark:divide-slate-700">
                    <?php foreach($allUsers as $u): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/30 transition">
                        <td class="px-8 py-6">
                            <div class="font-bold"><?= htmlspecialchars($u['username']) ?></div>
                            <div class="text-xs text-slate-400 italic"><?= htmlspecialchars($u['email']) ?></div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex flex-col gap-2">
                                <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase inline-block w-fit <?= $u['role']=='Admin'?'bg-red-500 text-white':'bg-blue-600 text-white' ?>">
                                    <?= $u['role'] ?>
                                </span>
                                <?php 
                                    $s_color = "text-green-500";
                                    if($u['status'] == 'Paused') $s_color = "text-yellow-500";
                                    if($u['status'] == 'Stopped') $s_color = "text-red-500";
                                ?>
                                <span class="text-[10px] font-bold uppercase tracking-widest <?= $s_color ?>">● <?= $u['status'] ?? 'Active' ?></span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <!-- Role Update Form -->
                                <form method="POST" action="update_user.php" class="inline-flex gap-2">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <select name="new_role" class="bg-slate-100 dark:bg-slate-700 text-[10px] font-bold p-2 rounded-xl outline-none border dark:border-slate-600">
                                        <option value="User" <?= $u['role']=='User'?'selected':'' ?>>User</option>
                                        <option value="Manager" <?= $u['role']=='Manager'?'selected':'' ?>>Manager</option>
                                        <option value="Admin" <?= $u['role']=='Admin'?'selected':'' ?>>Admin</option>
                                    </select>
                                    <button name="action" value="update_role" class="bg-slate-900 dark:bg-white text-white dark:text-black px-4 py-2 rounded-xl text-[10px] font-black uppercase active:scale-90 transition">Update</button>
                                </form>

                                <!-- Status Control (Requirement: Stop/Pause) -->
                                <?php if($u['id'] != $uid): ?>
                                <div class="flex gap-1 pl-4 border-l dark:border-slate-700">
                                    <a href="update_user.php?action=activate&uid=<?= $u['id'] ?>" class="p-2.5 bg-green-500/10 text-green-500 rounded-xl hover:bg-green-600 hover:text-white transition" title="Activate">▶</a>
                                    <a href="update_user.php?action=pause&uid=<?= $u['id'] ?>" class="p-2.5 bg-yellow-500/10 text-yellow-500 rounded-xl hover:bg-yellow-500 hover:text-black transition" title="Pause">⏸</a>
                                    <a href="update_user.php?action=stop&uid=<?= $u['id'] ?>" class="p-2.5 bg-red-500/10 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition" title="Stop">🚫</a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <!-- MANAGER & USER: DOCUMENT EXPLORER -->
        <div class="flex justify-between items-center mb-8 px-4">
            <h2 class="text-2xl font-black uppercase tracking-tighter italic">
                <?= $role==='Manager'?'Global Audit Log':'Confidential Files' ?>
            </h2>
        </div>

        <div class="grid gap-6">
            <?php if(empty($docs)): ?>
                <div class="bg-white dark:bg-slate-800 p-24 rounded-[3rem] text-center border-2 border-dashed dark:border-slate-700 opacity-60">
                    <p class="text-slate-400 font-bold uppercase tracking-widest italic">Vault Storage Empty</p>
                </div>
            <?php endif; ?>

            <?php foreach($docs as $doc): ?>
            <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border dark:border-slate-700 flex flex-col md:flex-row justify-between items-center gap-6 shadow-sm hover:shadow-2xl transition-all group">
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 bg-blue-50 dark:bg-blue-900/30 text-blue-600 rounded-3xl flex items-center justify-center text-3xl group-hover:rotate-6 transition duration-300">📄</div>
                    <div>
                        <h3 class="font-black text-xl tracking-tight"><?= htmlspecialchars($doc['file_name']) ?></h3>
                        <div class="flex gap-4 mt-1">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Encrypted AES-256-CBC</span>
                            <?php if($role === 'Manager'): ?>
                                <span class="text-[9px] font-black text-blue-500 uppercase tracking-widest">Auth: <?= htmlspecialchars($doc['username']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2">
                    <a href="view_file.php?id=<?= $doc['id'] ?>" class="px-5 py-3 bg-slate-100 dark:bg-slate-900 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition">Metadata & View</a>
                    <a href="download.php?id=<?= $doc['id'] ?>" class="px-5 py-3 bg-blue-100 dark:bg-blue-900/40 text-blue-600 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition">Download</a>
                    
                    <?php if($role === 'Manager'): ?>
                        <a href="verify_integrity.php?id=<?= $doc['id'] ?>" class="px-5 py-3 bg-green-500 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-green-500/20 active:scale-95 transition italic">Review & Verify</a>
                    <?php endif; ?>

                    <?php if($doc['user_id'] == $uid || $role === 'Admin'): ?>
                        <a href="delete_file.php?id=<?= $doc['id'] ?>" onclick="return confirm('Securely wipe file?')" class="px-5 py-3 bg-red-50 text-red-500 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-500 hover:text-white transition">Wipe</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ================= 3. UPLOAD MODAL (PDF Requirement: Logic + Validation) ================= -->
<div id="upMod" class="hidden fixed inset-0 bg-slate-900/95 backdrop-blur-xl flex items-center justify-center p-4 z-[200]">
    <div class="bg-white dark:bg-slate-800 p-12 rounded-[3.5rem] max-w-md w-full border dark:border-slate-700 shadow-2xl relative">
        <button onclick="document.getElementById('upMod').classList.add('hidden')" class="absolute top-8 right-8 text-slate-400 hover:text-white">✕</button>
        
        <h2 class="text-3xl font-black mb-2 tracking-tighter">Secure Engine</h2>
        <p class="text-sm text-slate-500 mb-10 italic leading-relaxed">System validates SHA-256 Hash and RSA Signatures before saving binary blobs.</p>
        
        <form action="upload_process.php" method="POST" enctype="multipart/form-data" class="space-y-8">
            <div class="p-12 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-[2.5rem] text-center hover:border-blue-500 transition relative group cursor-pointer">
                <input type="file" name="doc" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                <div class="text-5xl mb-4 group-hover:scale-110 transition duration-500">📁</div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Select PDF / IMAGE (Max 10MB)</p>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-5 rounded-3xl font-black text-lg shadow-xl shadow-blue-500/30 active:scale-95 transition-all">
                ENCRYPT & INITIALIZE
            </button>
        </form>
    </div>
</div>

</body>
</html>
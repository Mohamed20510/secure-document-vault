<?php
require_once 'config/db.php';

// RBAC & 3FA Security Check
if ($_SESSION['role'] !== 'Admin' || !isset($_SESSION['admin_3fa_verified'])) {
    header("Location: admin_gate.php");
    exit();
}

// STATUS MANAGEMENT LOGIC
if (isset($_GET['action']) && isset($_GET['uid'])) {
    $uid = $_GET['uid'];
    $action = $_GET['action'];
    
    // Prevent admin from stopping themselves
    if ($uid != $_SESSION['user_id']) {
        $valid_statuses = ['Active', 'Stopped', 'Paused'];
        if (in_array($action, $valid_statuses)) {
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$action, $uid]);
            header("Location: admin.php?msg=updated");
            exit();
        }
    }
}

include 'includes/header.php';
$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<div class="max-w-7xl mx-auto p-10">
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-4xl font-black italic">Identity Control <span class="text-red-500 text-sm tracking-widest uppercase">Level 3 Access</span></h1>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-[3rem] shadow-2xl border dark:border-slate-700 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] font-black uppercase text-slate-400">
                <tr>
                    <th class="px-8 py-6">User</th>
                    <th class="px-8 py-6">Role</th>
                    <th class="px-8 py-6">Account Status</th>
                    <th class="px-8 py-6 text-right">Management Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y dark:divide-slate-700">
                <?php foreach($users as $u): ?>
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/40 transition">
                    <td class="px-8 py-6">
                        <div class="font-bold"><?= htmlspecialchars($u['username']) ?></div>
                        <div class="text-xs text-slate-400"><?= $u['email'] ?></div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase <?= $u['role']=='Admin'?'bg-red-500 text-white':'bg-blue-100 text-blue-600' ?>">
                            <?= $u['role'] ?>
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <?php 
                            $s_color = 'text-green-500';
                            if($u['status'] == 'Stopped') $s_color = 'text-red-500';
                            if($u['status'] == 'Paused') $s_color = 'text-yellow-500';
                        ?>
                        <span class="font-black text-xs uppercase <?= $s_color ?>">● <?= $u['status'] ?></span>
                    </td>
                    <td class="px-8 py-6 text-right space-x-2">
                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                            <!-- Action Buttons -->
                            <a href="admin.php?action=Active&uid=<?= $u['id'] ?>" class="text-[10px] font-bold text-green-600 border border-green-200 px-3 py-1 rounded-lg hover:bg-green-600 hover:text-white transition">Activate</a>
                            <a href="admin.php?action=Paused&uid=<?= $u['uid'] ?>" class="text-[10px] font-bold text-yellow-600 border border-yellow-200 px-3 py-1 rounded-lg hover:bg-yellow-600 hover:text-white transition">Pause</a>
                            <a href="admin.php?action=Stopped&uid=<?= $u['id'] ?>" class="text-[10px] font-bold text-red-600 border border-red-200 px-3 py-1 rounded-lg hover:bg-red-600 hover:text-white transition">Stop</a>
                        <?php else: ?>
                            <span class="text-[10px] font-bold text-slate-300 italic">Self Account</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
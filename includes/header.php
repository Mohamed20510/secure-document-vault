<?php 
/**
 * SECURE DOCUMENT VAULT - UNIVERSAL HEADER
 * Manages: Secure Sessions, DB Connection, Dark Mode, and RBAC Navigation
 */
require_once 'config/db.php'; 
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureVault Pro | Enterprise Data Integrity</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        // Apply theme immediately on page load to prevent "White Flash"
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        // Tailwind Configuration for specific project branding
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        vaultBlue: '#3b82f6',
                        vaultDark: '#0f172a',
                    },
                    borderRadius: {
                        'vault': '2.5rem',
                    }
                }
            }
        }

        // Theme Toggle Function
        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
    
    <style>
        /* Modern Glassmorphism Effect */
        .nav-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }
        .dark .nav-glass {
            background: rgba(15, 23, 42, 0.8);
        }
        .active-link {
            position: relative;
        }
        .active-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #3b82f6;
            border-radius: 2px;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen transition-colors duration-500 font-sans">

<!-- Navigation Bar -->
<nav class="nav-glass border-b border-slate-200 dark:border-slate-800 sticky top-0 z-[100] transition-all h-20">
    <div class="max-w-7xl mx-auto px-6 h-full flex items-center justify-between">
        
        <!-- Logo Section -->
        <a href="index.php" class="flex items-center gap-3 group">
            <div class="bg-gradient-to-tr from-blue-600 to-indigo-500 p-2.5 rounded-2xl group-hover:rotate-12 transition-transform duration-300 shadow-lg shadow-blue-500/20">
                <span class="text-xl">🛡️</span>
            </div>
            <div class="flex flex-col">
                <span class="text-2xl font-black tracking-tighter leading-none bg-gradient-to-r from-blue-600 to-indigo-400 bg-clip-text text-transparent">
                    SecureVault
                </span>
                <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-slate-400">Pro-Edition</span>
            </div>
        </a>

        <!-- Right Side Menu -->
        <div class="flex items-center gap-4 md:gap-8">
            
            <!-- White/Dark Theme Toggle -->
            <button onclick="toggleTheme()" 
                    class="p-2.5 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:bg-blue-100 dark:hover:bg-blue-900/40 text-slate-500 dark:text-slate-400 transition-all active:scale-90 border border-transparent dark:border-slate-700"
                    title="Toggle Visual Theme">
                <span class="dark:hidden text-lg">🌙</span>
                <span class="hidden dark:inline text-lg">☀️</span>
            </button>

            <!-- Vertical Divider -->
            <div class="h-8 w-[1px] bg-slate-200 dark:bg-slate-700 hidden md:block"></div>

            <div class="flex items-center gap-2">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- LOGGED IN USER NAVIGATION -->
                    <a href="dashboard.php" class="text-sm font-bold hover:text-blue-600 transition px-3 py-2 rounded-xl">Vault</a>
                    
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'Admin'): ?> 
                        <!-- Admin Specific: Must pass admin_gate.php (3FA) -->
                        <a href="admin_gate.php" 
                           class="text-sm font-black text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 px-3 py-2 rounded-xl transition flex items-center gap-1">
                           <span class="text-xs">🔑</span> Control
                        </a> 
                    <?php endif; ?>

                    <!-- User Identity Badge -->
                    <div class="flex items-center gap-3 ml-2 pl-4 border-l dark:border-slate-800">
                        <div class="hidden md:flex flex-col items-end">
                            <span class="text-[11px] font-bold leading-none"><?= htmlspecialchars($_SESSION['username']) ?></span>
                            <span class="text-[9px] font-black text-blue-500 uppercase tracking-tighter"><?= $_SESSION['role'] ?></span>
                        </div>
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-400 flex items-center justify-center text-white font-black shadow-md border-2 border-white dark:border-slate-800">
                            <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?>
                        </div>
                        <a href="logout.php" 
                           class="bg-red-500 hover:bg-red-600 text-white px-5 py-2.5 rounded-2xl text-xs font-black shadow-lg shadow-red-500/30 transition-all active:scale-95 uppercase tracking-widest">
                            Exit
                        </a>
                    </div>

                <?php else: ?>
                    <!-- GUEST NAVIGATION -->
                    <a href="login.php" class="text-sm font-bold hover:text-blue-600 transition px-4">Sign In</a>
                    
                    <a href="register.php" 
                       class="bg-blue-600 text-white px-7 py-2.5 rounded-2xl text-sm font-black shadow-lg shadow-blue-500/40 hover:bg-blue-700 hover:-translate-y-0.5 transition-all active:scale-95 uppercase tracking-tighter">
                        Create Identity
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Page Content Container -->
<div class="relative pt-6">
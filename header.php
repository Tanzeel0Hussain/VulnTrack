<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VulnTrack - Bug Bounty Platform</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: '#0f172a',
                        darker: '#020617',
                        neonGreen: '#10b981',
                        neonBlue: '#3b82f6',
                        neonRed: '#ef4444'
                    },
                    fontFamily: {
                        mono: ['Courier New', 'Courier', 'monospace'],
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #020617; color: #f8fafc; }
        .cyber-border { border: 1px solid #10b981; box-shadow: 0 0 10px rgba(16, 185, 129, 0.2); }
        .cyber-glow:hover { box-shadow: 0 0 15px rgba(16, 185, 129, 0.5); }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col">

<nav class="bg-dark border-b border-gray-800 p-4">
    <div class="container mx-auto flex justify-between items-center">
        <a href="index.php" class="text-2xl font-mono font-bold text-neonGreen tracking-tighter">&lt;VulnTrack/&gt;</a>
        
        <div class="space-x-4 font-mono text-sm flex items-center">
            <a href="index.php" class="hover:text-neonGreen transition">Home</a>
            <a href="about.php" class="hover:text-neonGreen transition">About</a>
            <a href="contact.php" class="hover:text-neonGreen transition">Contact</a>
            <a href="leaderboard.php" class="hover:text-neonGreen transition">Leaderboard</a>
            
            <?php if(isLoggedIn()): ?>
                <?php if(isAdmin()): ?>
                    <a href="admin/dashboard.php" class="text-neonBlue hover:text-white transition">[Admin Panel]</a>
                <?php else: ?>
                    <a href="my_reports.php" class="hover:text-neonGreen transition">My Reports</a>
                    <a href="report_bug.php" class="text-neonRed hover:text-white transition">[Report Bug]</a>
                <?php endif; ?>
                <span class="text-gray-500 ml-4">|</span>
                <span class="text-gray-300 ml-4">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="logout.php" class="hover:text-red-400 transition ml-4">Logout</a>
            <?php else: ?>
                <a href="login.php" class="hover:text-neonGreen transition">Login</a>
                <a href="register.php" class="border border-neonGreen text-neonGreen px-4 py-1 rounded hover:bg-neonGreen hover:text-dark transition">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="flex-grow container mx-auto p-4 py-8">

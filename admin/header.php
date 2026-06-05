<?php require_once '../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VulnTrack - Admin Dashboard</title>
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
        .cyber-border { border: 1px solid #3b82f6; box-shadow: 0 0 10px rgba(59, 130, 246, 0.2); }
        .cyber-glow:hover { box-shadow: 0 0 15px rgba(59, 130, 246, 0.5); }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col">

<nav class="bg-dark border-b border-gray-800 p-4">
    <div class="container mx-auto flex justify-between items-center">
        <a href="../index.php" class="text-2xl font-mono font-bold text-neonBlue tracking-tighter">&lt;VulnTrack_Admin/&gt;</a>
        
        <div class="space-x-4 font-mono text-sm flex items-center">
            <a href="dashboard.php" class="hover:text-neonBlue transition">Dashboard</a>
            <a href="manage_reports.php" class="hover:text-neonBlue transition">Reports</a>
            <a href="manage_users.php" class="hover:text-neonBlue transition">Users</a>
            <a href="manage_messages.php" class="hover:text-neonBlue transition">Messages</a>
            
            <span class="text-gray-500 ml-4">|</span>
            <span class="text-gray-300 ml-4">Admin: <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="../logout.php" class="hover:text-red-400 transition ml-4">Logout</a>
        </div>
    </div>
</nav>

<main class="flex-grow container mx-auto p-4 py-8">

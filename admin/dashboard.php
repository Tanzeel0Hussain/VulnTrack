<?php
require_once 'header.php';

if(!isLoggedIn() || !isAdmin()){
    header("Location: ../index.php");
    exit();
}

// Stats
$users_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role='hacker'")->fetchColumn();
$reports_count = $pdo->query("SELECT COUNT(*) FROM vulnerabilities")->fetchColumn();
$pending_count = $pdo->query("SELECT COUNT(*) FROM vulnerabilities WHERE status='Pending'")->fetchColumn();
?>

<h2 class="text-3xl font-mono text-neonBlue mb-8">/admin_dashboard</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-dark p-6 rounded-lg cyber-border">
        <h3 class="text-xl font-mono text-gray-400">Total Hackers</h3>
        <p class="text-4xl font-bold text-neonGreen mt-2"><?= $users_count ?></p>
    </div>
    <div class="bg-dark p-6 rounded-lg cyber-border">
        <h3 class="text-xl font-mono text-gray-400">Total Reports</h3>
        <p class="text-4xl font-bold text-white mt-2"><?= $reports_count ?></p>
    </div>
    <div class="bg-dark p-6 rounded-lg cyber-border">
        <h3 class="text-xl font-mono text-gray-400">Pending Review</h3>
        <p class="text-4xl font-bold text-neonRed mt-2"><?= $pending_count ?></p>
    </div>
</div>

<div class="mt-12 text-center">
    <a href="manage_reports.php" class="inline-block bg-neonBlue text-white px-6 py-3 rounded font-mono font-bold hover:bg-blue-600 transition cyber-glow">Review Pending Reports</a>
</div>

<?php require_once 'footer.php'; ?>

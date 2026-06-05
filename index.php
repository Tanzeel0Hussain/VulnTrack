<?php require_once 'header.php'; ?>

<div class="flex flex-col items-center justify-center min-h-[70vh] text-center">
    <h1 class="text-5xl font-mono font-bold text-neonGreen mb-4 tracking-tighter">Welcome to VulnTrack</h1>
    <p class="text-xl text-gray-400 font-mono mb-8 max-w-2xl">The premier bug bounty and vulnerability tracking platform. Hack the planet, report bugs, earn points, and climb the leaderboard.</p>
    
    <div class="flex space-x-4">
        <?php if(!isLoggedIn()): ?>
            <a href="register.php" class="bg-neonGreen text-dark font-bold font-mono py-3 px-6 rounded hover:bg-green-400 transition cyber-glow">Start Hacking</a>
            <a href="login.php" class="border border-neonGreen text-neonGreen font-bold font-mono py-3 px-6 rounded hover:bg-neonGreen hover:text-dark transition">Access Terminal</a>
        <?php else: ?>
            <a href="report_bug.php" class="bg-neonRed text-white font-bold font-mono py-3 px-6 rounded hover:bg-red-500 transition cyber-glow shadow-[0_0_15px_rgba(239,68,68,0.5)]">Report Vulnerability</a>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
    <div class="bg-dark p-6 rounded-lg cyber-border">
        <h3 class="text-xl font-mono text-neonBlue mb-2">1. Discover</h3>
        <p class="text-gray-400 text-sm">Find vulnerabilities in our authorized targets. Look for XSS, SQLi, CSRF, and more.</p>
    </div>
    <div class="bg-dark p-6 rounded-lg cyber-border">
        <h3 class="text-xl font-mono text-neonGreen mb-2">2. Report</h3>
        <p class="text-gray-400 text-sm">Submit your findings with a detailed Proof of Concept (PoC) file to our secure portal.</p>
    </div>
    <div class="bg-dark p-6 rounded-lg cyber-border">
        <h3 class="text-xl font-mono text-yellow-400 mb-2">3. Earn</h3>
        <p class="text-gray-400 text-sm">Get verified by admins, earn points based on severity, and dominate the leaderboard.</p>
    </div>
</div>

<?php require_once 'footer.php'; ?>

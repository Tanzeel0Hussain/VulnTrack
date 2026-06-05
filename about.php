<?php require_once 'header.php'; ?>

<div class="max-w-4xl mx-auto mt-10">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-mono font-bold text-neonGreen tracking-tighter mb-4">/about_vulntrack</h2>
        <div class="h-1 w-24 bg-neonGreen mx-auto rounded"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <div class="bg-dark p-6 rounded-lg cyber-border">
            <h3 class="text-xl font-mono text-neonBlue mb-4">&gt; Our Mission</h3>
            <p class="text-gray-300 leading-relaxed text-sm">
                VulnTrack is a next-generation collaborative vulnerability tracking and bug bounty platform. Our mission is to bridge the gap between ethical hackers and system administrators to build a safer, more secure web ecosystem. By gamifying security reporting, we encourage continuous testing and responsible disclosure.
            </p>
        </div>
        <div class="bg-dark p-6 rounded-lg cyber-border">
            <h3 class="text-xl font-mono text-neonRed mb-4">&gt; Rules of Engagement</h3>
            <ul class="text-gray-300 space-y-2 text-sm font-mono">
                <li><span class="text-neonRed">*</span> No Denial of Service (DoS/DDoS) attacks.</li>
                <li><span class="text-neonRed">*</span> Do not access or modify private user data.</li>
                <li><span class="text-neonRed">*</span> Report findings immediately to the console.</li>
                <li><span class="text-neonRed">*</span> Avoid automated scanners that degrade performance.</li>
            </ul>
        </div>
    </div>

    <div class="bg-dark p-8 rounded-lg cyber-border mb-12">
        <h3 class="text-2xl font-mono text-neonGreen mb-6 text-center">&gt; Security Severity Guide</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center font-mono">
            <div class="p-4 bg-darker rounded border border-gray-800">
                <span class="text-gray-400 font-bold block text-lg">Low</span>
                <span class="text-xs text-gray-500 block mt-1">50 Points</span>
                <p class="text-[10px] text-gray-400 mt-2">Minor UI bugs, content spoofing.</p>
            </div>
            <div class="p-4 bg-darker rounded border border-gray-850">
                <span class="text-yellow-400 font-bold block text-lg">Medium</span>
                <span class="text-xs text-gray-500 block mt-1">150 Points</span>
                <p class="text-[10px] text-gray-400 mt-2">CSRF on minor forms, low impact IDOR.</p>
            </div>
            <div class="p-4 bg-darker rounded border border-gray-800">
                <span class="text-orange-500 font-bold block text-lg">High</span>
                <span class="text-xs text-gray-500 block mt-1">500 Points</span>
                <p class="text-[10px] text-gray-400 mt-2">Stored XSS, SQLi, High-impact IDOR.</p>
            </div>
            <div class="p-4 bg-darker rounded border border-gray-800">
                <span class="text-neonRed font-bold block text-lg">Critical</span>
                <span class="text-xs text-gray-500 block mt-1">1500 Points</span>
                <p class="text-[10px] text-gray-400 mt-2">Remote Code Execution (RCE), SQLi with DB takeover.</p>
            </div>
        </div>
    </div>

    <div class="text-center font-mono text-sm text-gray-400">
        Need assistance or custom scopes? <a href="contact.php" class="text-neonGreen hover:underline">Establish secure contact connection &gt;</a>
    </div>
</div>

<?php require_once 'footer.php'; ?>

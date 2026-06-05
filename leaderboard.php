<?php
require_once 'header.php';

// Fetch top 10 hackers
$stmt = $pdo->query("SELECT username, points FROM users WHERE role = 'hacker' ORDER BY points DESC LIMIT 10");
$hackers = $stmt->fetchAll();
?>

<div class="max-w-4xl mx-auto mt-10">
    <h2 class="text-3xl font-mono text-neonBlue mb-8 text-center cyber-glow">/Global_Leaderboard</h2>
    
    <div class="bg-dark rounded-lg cyber-border overflow-hidden">
        <table class="w-full text-left font-mono">
            <thead class="bg-darker border-b border-gray-800 text-gray-400">
                <tr>
                    <th class="p-4">Rank</th>
                    <th class="p-4">Hacker Alias</th>
                    <th class="p-4 text-right">Reputation Points</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                <?php if(count($hackers) > 0): ?>
                    <?php foreach($hackers as $index => $hacker): ?>
                        <tr class="border-b border-gray-800 hover:bg-gray-900 transition">
                            <td class="p-4">#<?= $index + 1 ?></td>
                            <td class="p-4 text-neonGreen font-bold"><?= htmlspecialchars($hacker['username']) ?></td>
                            <td class="p-4 text-right"><?= number_format($hacker['points']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="p-4 text-center text-gray-500">No hackers found. The grid is quiet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>

<?php
require_once 'header.php';

if(!isLoggedIn() || isAdmin()){
    header("Location: index.php");
    exit();
}

// Handle delete
if(isset($_POST['delete_id']) && verifyCsrfToken($_POST['csrf_token'])){
    $delete_id = (int)$_POST['delete_id'];
    // Only delete if it belongs to the user and is still Pending
    $stmt = $pdo->prepare("DELETE FROM vulnerabilities WHERE id = ? AND hacker_id = ? AND status = 'Pending'");
    $stmt->execute([$delete_id, $_SESSION['user_id']]);
}

// Fetch user's reports
$stmt = $pdo->prepare("SELECT * FROM vulnerabilities WHERE hacker_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll();
?>

<div class="max-w-6xl mx-auto mt-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-mono text-neonGreen">/my_reports</h2>
        <a href="report_bug.php" class="bg-neonRed text-white px-4 py-2 rounded hover:bg-red-500 transition font-mono cyber-glow">New Report</a>
    </div>
    
    <div class="bg-dark rounded-lg cyber-border overflow-hidden">
        <table class="w-full text-left font-sans">
            <thead class="bg-darker border-b border-gray-800 text-gray-400 font-mono">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Title</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Severity</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Date</th>
                    <th class="p-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                <?php if(count($reports) > 0): ?>
                    <?php foreach($reports as $report): ?>
                        <tr class="border-b border-gray-800 hover:bg-gray-900 transition">
                            <td class="p-4 font-mono text-gray-500">#<?= $report['id'] ?></td>
                            <td class="p-4"><?= htmlspecialchars($report['title']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($report['category']) ?></td>
                            <td class="p-4">
                                <?php
                                $color = 'text-gray-400';
                                if($report['severity'] == 'Medium') $color = 'text-yellow-400';
                                if($report['severity'] == 'High') $color = 'text-orange-500';
                                if($report['severity'] == 'Critical') $color = 'text-red-500';
                                echo "<span class='$color font-bold'>" . $report['severity'] . "</span>";
                                ?>
                            </td>
                            <td class="p-4">
                                <?php
                                $s_color = 'text-gray-400';
                                if($report['status'] == 'Verified') $s_color = 'text-neonGreen';
                                if($report['status'] == 'Resolved') $s_color = 'text-neonBlue';
                                if($report['status'] == 'Rejected') $s_color = 'text-red-500';
                                echo "<span class='$s_color font-bold'>" . $report['status'] . "</span>";
                                ?>
                            </td>
                            <td class="p-4 text-sm"><?= date('M d, Y', strtotime($report['created_at'])) ?></td>
                            <td class="p-4 text-center">
                                <?php if($report['status'] == 'Pending'): ?>
                                    <form method="POST" action="" class="inline" onsubmit="return confirm('Delete this draft report?');">
                                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                        <input type="hidden" name="delete_id" value="<?= $report['id'] ?>">
                                        <button type="submit" class="text-red-400 hover:text-red-500 underline font-mono text-sm">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-gray-600 font-mono text-sm">Locked</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500 font-mono">No reports found. Start hacking!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>

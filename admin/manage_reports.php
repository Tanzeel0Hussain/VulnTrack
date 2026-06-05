<?php
require_once 'header.php';

if(!isLoggedIn() || !isAdmin()){
    header("Location: ../index.php");
    exit();
}

// Handle Update Status
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status']) && verifyCsrfToken($_POST['csrf_token'])){
    $report_id = (int)$_POST['report_id'];
    $new_status = $_POST['new_status'];
    $hacker_id = (int)$_POST['hacker_id'];
    $severity = $_POST['severity'];

    // Update status
    $stmt = $pdo->prepare("UPDATE vulnerabilities SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $report_id]);

    // Reward points if Verified
    if($new_status == 'Verified'){
        $points = 0;
        if($severity == 'Low') $points = 50;
        if($severity == 'Medium') $points = 150;
        if($severity == 'High') $points = 500;
        if($severity == 'Critical') $points = 1500;

        $stmt = $pdo->prepare("UPDATE users SET points = points + ? WHERE id = ?");
        $stmt->execute([$points, $hacker_id]);
    }
}

// Fetch all reports
$stmt = $pdo->query("SELECT v.*, u.username FROM vulnerabilities v JOIN users u ON v.hacker_id = u.id ORDER BY v.created_at DESC");
$reports = $stmt->fetchAll();
?>

<h2 class="text-3xl font-mono text-neonBlue mb-6">/manage_reports</h2>

<div class="bg-dark rounded-lg cyber-border overflow-hidden overflow-x-auto">
    <table class="w-full text-left font-sans min-w-[800px]">
        <thead class="bg-darker border-b border-gray-800 text-gray-400 font-mono">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Hacker</th>
                <th class="p-4">Title</th>
                <th class="p-4">Severity</th>
                <th class="p-4">Status</th>
                <th class="p-4">PoC</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody class="text-gray-300">
            <?php foreach($reports as $report): ?>
                <tr class="border-b border-gray-800 hover:bg-gray-900 transition">
                    <td class="p-4 font-mono">#<?= $report['id'] ?></td>
                    <td class="p-4 font-bold text-neonGreen"><?= htmlspecialchars($report['username']) ?></td>
                    <td class="p-4">
                        <div class="font-bold"><?= htmlspecialchars($report['title']) ?></div>
                        <div class="text-xs text-gray-500 truncate w-48" title="<?= htmlspecialchars($report['description']) ?>"><?= htmlspecialchars($report['description']) ?></div>
                    </td>
                    <td class="p-4"><?= $report['severity'] ?></td>
                    <td class="p-4">
                        <?php
                            $s_color = 'text-gray-400';
                            if($report['status'] == 'Verified') $s_color = 'text-neonGreen';
                            if($report['status'] == 'Resolved') $s_color = 'text-neonBlue';
                            if($report['status'] == 'Rejected') $s_color = 'text-red-500';
                            echo "<span class='$s_color font-bold'>" . $report['status'] . "</span>";
                        ?>
                    </td>
                    <td class="p-4 text-sm">
                        <?php if($report['poc_file']): ?>
                            <a href="../<?= $report['poc_file'] ?>" target="_blank" class="text-neonBlue hover:underline">View PoC</a>
                        <?php else: ?>
                            <span class="text-gray-600">No file</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4">
                        <form method="POST" action="" class="flex items-center space-x-2">
                            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                            <input type="hidden" name="report_id" value="<?= $report['id'] ?>">
                            <input type="hidden" name="hacker_id" value="<?= $report['hacker_id'] ?>">
                            <input type="hidden" name="severity" value="<?= $report['severity'] ?>">
                            
                            <select name="new_status" class="bg-darker border border-gray-700 rounded p-1 text-sm outline-none focus:border-neonBlue text-gray-300">
                                <option value="Pending" <?= $report['status']=='Pending'?'selected':'' ?>>Pending</option>
                                <option value="Verified" <?= $report['status']=='Verified'?'selected':'' ?>>Verified</option>
                                <option value="Resolved" <?= $report['status']=='Resolved'?'selected':'' ?>>Resolved</option>
                                <option value="Rejected" <?= $report['status']=='Rejected'?'selected':'' ?>>Rejected</option>
                            </select>
                            
                            <button type="submit" name="update_status" class="bg-neonBlue text-white px-2 py-1 rounded text-xs hover:bg-blue-500 transition">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'footer.php'; ?>

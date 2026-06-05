<?php
require_once 'header.php';

if(!isLoggedIn() || !isAdmin()){
    header("Location: ../index.php");
    exit();
}

// Handle Delete Message
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_msg']) && verifyCsrfToken($_POST['csrf_token'])){
    $msg_id = (int)$_POST['msg_id'];
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([$msg_id]);
}

// Fetch all messages
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<h2 class="text-3xl font-mono text-neonBlue mb-6">/manage_contact_signals</h2>

<div class="bg-dark rounded-lg cyber-border overflow-hidden overflow-x-auto">
    <table class="w-full text-left font-sans min-w-[700px]">
        <thead class="bg-darker border-b border-gray-800 text-gray-400 font-mono">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Sender</th>
                <th class="p-4">Subject</th>
                <th class="p-4">Message Payload</th>
                <th class="p-4">Date</th>
                <th class="p-4 text-center">Action</th>
            </tr>
        </thead>
        <tbody class="text-gray-300">
            <?php if(count($messages) > 0): ?>
                <?php foreach($messages as $msg): ?>
                    <tr class="border-b border-gray-800 hover:bg-gray-900 transition">
                        <td class="p-4 font-mono text-gray-500">#<?= $msg['id'] ?></td>
                        <td class="p-4">
                            <div class="font-bold text-white"><?= htmlspecialchars($msg['name']) ?></div>
                            <div class="text-xs text-neonGreen"><?= htmlspecialchars($msg['email']) ?></div>
                        </td>
                        <td class="p-4 font-semibold text-neonBlue"><?= htmlspecialchars($msg['subject']) ?></td>
                        <td class="p-4 text-sm text-gray-400 max-w-xs break-all">
                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                        </td>
                        <td class="p-4 text-sm font-mono"><?= date('M d, Y H:i', strtotime($msg['created_at'])) ?></td>
                        <td class="p-4 text-center">
                            <form method="POST" action="" onsubmit="return confirm('Purge this message permanently?');">
                                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                <input type="hidden" name="msg_id" value="<?= $msg['id'] ?>">
                                <button type="submit" name="delete_msg" class="text-red-500 hover:text-red-400 font-mono text-sm underline">Purge</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500 font-mono">No contact signals detected. The frequency is quiet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'footer.php'; ?>

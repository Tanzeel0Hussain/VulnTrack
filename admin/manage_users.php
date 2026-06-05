<?php
require_once 'header.php';

if(!isLoggedIn() || !isAdmin()){
    header("Location: ../index.php");
    exit();
}

// Handle Delete User
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_user']) && verifyCsrfToken($_POST['csrf_token'])){
    $user_id = (int)$_POST['user_id'];
    if($user_id != $_SESSION['user_id']){ // Can't delete self
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
    }
}

// Fetch users
$stmt = $pdo->query("SELECT * FROM users ORDER BY role, created_at DESC");
$users = $stmt->fetchAll();
?>

<h2 class="text-3xl font-mono text-neonBlue mb-6">/manage_users</h2>

<div class="bg-dark rounded-lg cyber-border overflow-hidden">
    <table class="w-full text-left font-sans">
        <thead class="bg-darker border-b border-gray-800 text-gray-400 font-mono">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Username</th>
                <th class="p-4">Email</th>
                <th class="p-4">Role</th>
                <th class="p-4">Points</th>
                <th class="p-4 text-center">Action</th>
            </tr>
        </thead>
        <tbody class="text-gray-300">
            <?php foreach($users as $user): ?>
                <tr class="border-b border-gray-800 hover:bg-gray-900 transition">
                    <td class="p-4 font-mono text-gray-500">#<?= $user['id'] ?></td>
                    <td class="p-4 font-bold text-white"><?= htmlspecialchars($user['username']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($user['email']) ?></td>
                    <td class="p-4">
                        <?php if($user['role'] == 'admin'): ?>
                            <span class="text-neonBlue font-bold text-sm">ADMIN</span>
                        <?php else: ?>
                            <span class="text-neonGreen text-sm">HACKER</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-yellow-400"><?= $user['points'] ?></td>
                    <td class="p-4 text-center">
                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" action="" onsubmit="return confirm('Delete this user? All their reports will be cascade deleted.');">
                                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <button type="submit" name="delete_user" class="text-red-500 hover:text-red-400 font-mono text-sm underline">Ban / Delete</button>
                            </form>
                        <?php else: ?>
                            <span class="text-gray-600 font-mono text-sm">You</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'footer.php'; ?>

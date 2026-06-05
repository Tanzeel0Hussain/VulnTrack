<?php
require_once 'header.php';

if(isLoggedIn()){
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!verifyCsrfToken($_POST['csrf_token'])){
        $error = "Invalid CSRF token.";
    } else {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if(empty($username) || empty($email) || empty($password)){
            $error = "All fields are required.";
        } else {
            // Check if username or email exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if($stmt->rowCount() > 0){
                $error = "Username or email already exists.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                if($stmt->execute([$username, $email, $hashed_password])){
                    $success = "Registration successful! You can now login.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        }
    }
}
?>

<div class="max-w-md mx-auto mt-10">
    <div class="bg-dark p-8 rounded-lg cyber-border cyber-glow">
        <h2 class="text-2xl font-mono text-neonGreen mb-6 text-center">/register_hacker</h2>
        
        <?php if($error): ?>
            <div class="bg-red-900 border border-red-500 text-red-200 px-4 py-2 rounded mb-4 font-mono text-sm"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="bg-green-900 border border-green-500 text-green-200 px-4 py-2 rounded mb-4 font-mono text-sm"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <div class="mb-4">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="username">Username</label>
                <input class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonGreen" id="username" name="username" type="text" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="email">Email</label>
                <input class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonGreen" id="email" name="email" type="email" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="password">Password</label>
                <input class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonGreen" id="password" name="password" type="password" required>
            </div>
            <div class="flex items-center justify-between">
                <button class="bg-neonGreen hover:bg-green-400 text-dark font-bold font-mono py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full transition" type="submit">
                    Execute
                </button>
            </div>
            <div class="mt-4 text-center">
                <a class="inline-block align-baseline font-mono text-sm text-gray-400 hover:text-neonGreen" href="login.php">
                    Already have access? Login
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>

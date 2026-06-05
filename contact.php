<?php
require_once 'header.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!verifyCsrfToken($_POST['csrf_token'])){
        $error = "Secure Session verification failed (Invalid CSRF token).";
    } else {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $subject = trim($_POST['subject']);
        $message = trim($_POST['message']);

        if(empty($name) || empty($email) || empty($subject) || empty($message)){
            $error = "All transmission parameters are mandatory.";
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = "Invalid routing address (email).";
        } else {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            if($stmt->execute([$name, $email, $subject, $message])){
                $success = "Signal sent successfully. Our security handlers will evaluate your request shortly.";
            } else {
                $error = "Internal transmission error: Failed to save signal.";
            }
        }
    }
}
?>

<div class="max-w-2xl mx-auto mt-10">
    <div class="bg-dark p-8 rounded-lg cyber-border">
        <h2 class="text-2xl font-mono text-neonBlue mb-6">/secure_contact_gateway</h2>
        
        <?php if($error): ?>
            <div class="bg-red-900 border border-red-500 text-red-200 px-4 py-2 rounded mb-4 font-mono text-sm"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="bg-green-900 border border-green-500 text-green-200 px-4 py-2 rounded mb-4 font-mono text-sm"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            
            <div class="mb-4">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="name">Operator Name</label>
                <input class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonBlue" id="name" name="name" type="text" required placeholder="e.g. John Doe">
            </div>

            <div class="mb-4">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="email">Communication Email</label>
                <input class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonBlue" id="email" name="email" type="email" required placeholder="e.g. agent@vulntrack.local">
            </div>

            <div class="mb-4">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="subject">Gateway Subject</label>
                <input class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonBlue" id="subject" name="subject" type="text" required placeholder="e.g. Scope Clarification Request">
            </div>

            <div class="mb-6">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="message">Secure Message Payload</label>
                <textarea class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonBlue h-32" id="message" name="message" required placeholder="Type your message here..."></textarea>
            </div>

            <div class="flex items-center justify-end">
                <button class="bg-neonBlue hover:bg-blue-600 text-white font-bold font-mono py-2 px-6 rounded focus:outline-none focus:shadow-outline transition cyber-glow" type="submit">
                    Send Signal
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>

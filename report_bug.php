<?php
require_once 'header.php';

if(!isLoggedIn() || isAdmin()){
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!verifyCsrfToken($_POST['csrf_token'])){
        $error = "Invalid CSRF token.";
    } else {
        $title = trim($_POST['title']);
        $category = $_POST['category'];
        $severity = $_POST['severity'];
        $description = trim($_POST['description']);
        
        $poc_file = null;

        // File upload handling
        if(isset($_FILES['poc_file']) && $_FILES['poc_file']['error'] == 0){
            $allowed = ['jpg', 'jpeg', 'png', 'txt', 'pdf', 'zip'];
            $filename = $_FILES['poc_file']['name'];
            $filetype = $_FILES['poc_file']['type'];
            $filesize = $_FILES['poc_file']['size'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if(!in_array($ext, $allowed)){
                $error = "Error: Please select a valid file format (jpg, png, txt, pdf, zip).";
            } elseif($filesize > 5 * 1024 * 1024){
                $error = "Error: File size is larger than the allowed limit (5MB).";
            } else {
                $new_filename = uniqid() . '.' . $ext;
                $upload_dir = 'uploads/';
                if(!is_dir($upload_dir)){
                    mkdir($upload_dir, 0777, true);
                }
                $filepath = $upload_dir . $new_filename;
                
                if(move_uploaded_file($_FILES['poc_file']['tmp_name'], $filepath)){
                    $poc_file = $filepath;
                } else {
                    $error = "Error uploading file.";
                }
            }
        }

        if(empty($error)){
            $stmt = $pdo->prepare("INSERT INTO vulnerabilities (hacker_id, title, category, severity, description, poc_file) VALUES (?, ?, ?, ?, ?, ?)");
            if($stmt->execute([$_SESSION['user_id'], $title, $category, $severity, $description, $poc_file])){
                $success = "Vulnerability reported successfully. Awaiting admin verification.";
            } else {
                $error = "Database error occurred.";
            }
        }
    }
}
?>

<div class="max-w-2xl mx-auto mt-10">
    <div class="bg-dark p-8 rounded-lg cyber-border">
        <h2 class="text-2xl font-mono text-neonRed mb-6">/report_vulnerability</h2>
        
        <?php if($error): ?>
            <div class="bg-red-900 border border-red-500 text-red-200 px-4 py-2 rounded mb-4 font-mono text-sm"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="bg-green-900 border border-green-500 text-green-200 px-4 py-2 rounded mb-4 font-mono text-sm"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            
            <div class="mb-4">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="title">Vulnerability Title</label>
                <input class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonRed" id="title" name="title" type="text" required placeholder="e.g. Stored XSS in Profile Page">
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-400 font-mono text-sm mb-2" for="category">Category</label>
                    <select class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonRed" id="category" name="category" required>
                        <option value="XSS">Cross-Site Scripting (XSS)</option>
                        <option value="SQLi">SQL Injection (SQLi)</option>
                        <option value="CSRF">Cross-Site Request Forgery (CSRF)</option>
                        <option value="RCE">Remote Code Execution (RCE)</option>
                        <option value="IDOR">Insecure Direct Object Reference (IDOR)</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-400 font-mono text-sm mb-2" for="severity">Severity</label>
                    <select class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonRed" id="severity" name="severity" required>
                        <option value="Low" class="text-gray-400">Low</option>
                        <option value="Medium" class="text-yellow-400">Medium</option>
                        <option value="High" class="text-orange-500">High</option>
                        <option value="Critical" class="text-red-500">Critical</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="description">Detailed Description & Steps to Reproduce</label>
                <textarea class="w-full bg-darker text-white border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonRed h-32" id="description" name="description" required placeholder="1. Go to...\n2. Insert payload...\n3. Observe..."></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-400 font-mono text-sm mb-2" for="poc_file">Proof of Concept (PoC) File (Optional)</label>
                <input class="w-full bg-darker text-gray-400 border border-gray-700 rounded py-2 px-3 focus:outline-none focus:border-neonRed" id="poc_file" name="poc_file" type="file" accept=".jpg,.jpeg,.png,.txt,.pdf,.zip">
                <p class="text-xs text-gray-500 mt-1">Allowed: jpg, png, txt, pdf, zip. Max 5MB.</p>
            </div>

            <div class="flex items-center justify-end">
                <button class="bg-neonRed hover:bg-red-500 text-white font-bold font-mono py-2 px-6 rounded focus:outline-none focus:shadow-outline transition cyber-glow" type="submit">
                    Submit Report
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>

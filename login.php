<?php 
require_once 'db.php'; 

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $query = $dbConn->prepare("SELECT * FROM users WHERE username = :username");
        $query->execute(['username' => $username]);
        $user = $query->fetch();

        // Password Verification
        if ($user && password_verify($password, $user['password'])) {
            // Authentication Success
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION['uid'] = $user['uid'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

require_once 'header.php';
?>

<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-200">
    <h2 class="text-2xl font-bold mb-6 text-center">User Login</h2>

    <?php if (isset($_GET['registered'])): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">Registration successful! Please log in.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" class="space-y-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Username</label>
            <input type="text" name="username" required class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password" required class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <button type="submit" class="w-full bg-slate-900 text-white py-2 rounded font-semibold hover:bg-slate-800">Login</button>
    </form>
</div>

</main></body></html>
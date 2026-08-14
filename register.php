<?php 
require_once 'db.php'; 

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Server-side Form Validation
    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($errors)) {
        // Password Hashing
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        try {
            $query = $dbConn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $query->execute([
                'username' => $username,
                'email'    => $email,
                'password' => $hashed_password
            ]);
            header("Location: login.php?registered=1");
            exit();
        } catch (PDOException $e) {
            $errors[] = "Username or Email already exists.";
        }
    }
}

require_once 'header.php';
?>

<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-200">
    <h2 class="text-2xl font-bold mb-6 text-center">Create an Account</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php" class="space-y-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Username</label>
            <input type="text" name="username" required class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" required class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password" required class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-semibold hover:bg-blue-700">Register</button>
    </form>
</div>

</main></body></html>
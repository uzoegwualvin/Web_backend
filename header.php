<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800">
    <nav class="bg-indigo-950 text-white p-4 shadow-md">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="font-bold text-xl tracking-wide">DevProjects Hub</a>
            <div class="space-x-4">
                <a href="index.php" class="hover:text-blue-400">Public Projects</a>
                <?php if (isset($_SESSION['uid'])): ?>
                    <a href="dashboard.php" class="hover:text-blue-400">My Dashboard</a>
                    <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-sm font-semibold">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="hover:text-blue-400">Login</a>
                    <a href="register.php" class="bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded text-sm font-semibold">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="max-w-6xl mx-auto p-6">
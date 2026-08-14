<?php 
require_once 'db.php'; 
require_once 'header.php';

$pid = $_GET['id'] ?? null;

if (!$pid) {
    header("Location: index.php");
    exit();
}

// join projects and users table to fetch user email with safety
$query = $dbConn->prepare("SELECT p.*, u.email FROM projects p JOIN users u ON p.uid = u.uid WHERE p.pid = :pid");
$query->execute(['pid' => $pid]);
$project = $query->fetch();

if (!$project) {
    echo "<p class='text-red-500 font-bold'>Project not found.</p>";
    exit();
}
?>

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-200">
    <a href="index.php" class="text-sm text-gray-500 hover:underline mb-4 inline-block">&larr; Back to all projects</a>
    <h1 class="text-3xl font-bold text-slate-900 mb-2"><?= cleanInput($project['title']) ?></h1>
    <div class="flex items-center gap-3 mb-6">
        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
            Phase: <?= cleanInput($project['phase']) ?>
        </span>
    </div>

    <div class="space-y-4 mb-6">
        <div>
            <h3 class="font-semibold text-gray-700">Description</h3>
            <p class="text-gray-600"><?= cleanInput($project['short_description']) ?></p>
        </div>
        <div class="grid grid-cols-2 gap-4 pt-4 border-t">
            <div>
                <p class="text-xs text-gray-500 uppercase font-bold">Start Date</p>
                <p class="font-semibold"><?= cleanInput($project['start_date']) ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase font-bold">End Date</p>
                <p class="font-semibold"><?= cleanInput($project['end_date']) ?></p>
            </div>
        </div>
        <div class="pt-4 border-t">
            <p class="text-xs text-gray-500 uppercase font-bold">Project Lead Contact</p>
            <p class="font-semibold text-blue-600"><?= cleanInput($project['email']) ?></p>
        </div>
    </div>
</div>

</main></body></html>
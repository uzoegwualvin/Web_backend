<?php 
require_once 'db.php'; 
require_once 'header.php';

$search = $_GET['search'] ?? '';

// sql statement that reduces risk of injection
$sql = "SELECT pid, title, start_date, short_description FROM projects";
if (!empty($search)) {
    $sql .= " WHERE title LIKE :search OR start_date LIKE :search";
}
$sql .= " ORDER BY start_date DESC";

$query = $dbConn->prepare($sql);
if (!empty($search)) {
    $query->execute(['search' => "%$search%"]);
} else {
    $query->execute();
}
$projects = $query->fetchAll();
?>

<div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
    <h1 class="text-3xl font-bold">Public Software Projects</h1>
    <form method="GET" action="index.php" class="flex gap-2 w-full md:w-auto">
        <input type="text" name="search" placeholder="Search by title or start date..." 
               value="<?= cleanInput($search) ?>" 
               class="px-4 py-2 border rounded-lg w-full md:w-80 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700">Search</button>
    </form>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if (count($projects) > 0): ?>
        <?php foreach ($projects as $project): ?>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-bold mb-2 text-slate-900"><?= cleanInput($project['title']) ?></h2>
                    <p class="text-xs font-semibold text-blue-600 mb-3">Started: <?= cleanInput($project['start_date']) ?></p>
                    <p class="text-gray-600 text-sm mb-4"><?= cleanInput($project['short_description']) ?></p>
                </div>
                <a href="project-detail.php?id=<?= $project['pid'] ?>" class="text-blue-600 hover:underline font-semibold text-sm">View Full Details &rarr;</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-gray-500 col-span-full">No projects found matching your criteria.</p>
    <?php endif; ?>
</div>

</main></body></html>
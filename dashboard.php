<?php 
require_once 'db.php'; 

// Authentication Check
if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['uid'];
$message = '';
$editProject = null;

// Handle Project Add / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $description = trim($_POST['short_description']);
    $phase = $_POST['phase'];
    $pid = $_POST['pid'] ?? null;

    if (!empty($title) && !empty($start_date) && !empty($end_date) && !empty($description) && !empty($phase)) {
        if ($pid) {
            // Verify the user owns this project before updating
            $query = $dbConn->prepare("UPDATE projects SET title = :title, start_date = :start_date, end_date = :end_date, short_description = :desc, phase = :phase WHERE pid = :pid AND uid = :uid");
            $query->execute([
                'title' => $title, 'start_date' => $start_date, 'end_date' => $end_date,
                'desc' => $description, 'phase' => $phase, 'pid' => $pid, 'uid' => $uid
            ]);
            $message = "Project updated successfully!";
        } else {
            // Add new project
            $query = $dbConn->prepare("INSERT INTO projects (title, start_date, end_date, short_description, phase, uid) VALUES (:title, :start_date, :end_date, :desc, :phase, :uid)");
            $query->execute([
                'title' => $title, 'start_date' => $start_date, 'end_date' => $end_date,
                'desc' => $description, 'phase' => $phase, 'uid' => $uid
            ]);
            $message = "Project added successfully!";
        }
    } else {
        $message = "Please complete all fields correctly.";
    }
}

// Handle Edit Fetch
if (isset($_GET['edit'])) {
    $edit_pid = $_GET['edit'];
    // Fetch only if project belongs to logged in user
    $query = $dbConn->prepare("SELECT * FROM projects WHERE pid = :pid AND uid = :uid");
    $query->execute(['pid' => $edit_pid, 'uid' => $uid]);
    $editProject = $query->fetch();
}

// fetch user's own projects
$query = $dbConn->prepare("SELECT * FROM projects WHERE uid = :uid ORDER BY start_date DESC");
$query->execute(['uid' => $uid]);
$myProjects = $query->fetchAll();

require_once 'header.php';
?>

<div class="grid lg:grid-cols-3 gap-8">
    <!-- Form for Add/Edit -->
    <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-md border h-fit">
        <h2 class="text-xl font-bold mb-4"><?= $editProject ? 'Edit Project' : 'Add New Project' ?></h2>
        
        <?php if ($message): ?>
            <div class="bg-blue-100 text-blue-800 p-3 rounded mb-4 text-sm"><?= cleanInput($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="dashboard.php" class="space-y-3">
            <?php if ($editProject): ?>
                <input type="hidden" name="pid" value="<?= $editProject['pid'] ?>">
            <?php endif; ?>

            <div>
                <label class="block text-xs font-bold uppercase mb-1">Title</label>
                <input type="text" name="title" value="<?= cleanInput($editProject['title'] ?? '') ?>" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Start Date</label>
                <input type="date" name="start_date" value="<?= cleanInput($editProject['start_date'] ?? '') ?>" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase mb-1">End Date</label>
                <input type="date" name="end_date" value="<?= cleanInput($editProject['end_date'] ?? '') ?>" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Phase</label>
                <select name="phase" class="w-full border p-2 rounded">
                    <?php 
                    $phases = ['design', 'development', 'testing', 'deployment', 'complete'];
                    foreach ($phases as $p): 
                        $selected = ($editProject['phase'] ?? '') === $p ? 'selected' : '';
                    ?>
                        <option value="<?= $p ?>" <?= $selected ?>><?= ucfirst($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Short Description</label>
                <textarea name="short_description" rows="3" required class="w-full border p-2 rounded"><?= cleanInput($editProject['short_description'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-semibold hover:bg-blue-700">
                <?= $editProject ? 'Update Project' : 'Save Project' ?>
            </button>
            <?php if ($editProject): ?>
                <a href="dashboard.php" class="block text-center text-xs text-gray-500 mt-2">Cancel Editing</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- My Projects List -->
    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md border">
        <h2 class="text-xl font-bold mb-4">My Managed Projects</h2>
        <div class="divide-y">
            <?php if (count($myProjects) > 0): ?>
                <?php foreach ($myProjects as $p): ?>
                    <div class="py-4 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg"><?= cleanInput($p['title']) ?></h3>
                            <p class="text-xs text-gray-500">Phase: <span class="font-semibold text-blue-600"><?= cleanInput($p['phase']) ?></span> | Dates: <?= cleanInput($p['start_date']) ?> to <?= cleanInput($p['end_date']) ?></p>
                        </div>
                        <a href="dashboard.php?edit=<?= $p['pid'] ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs px-3 py-1.5 rounded font-semibold">Edit</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 py-4">You have not created any projects yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</main></body></html>
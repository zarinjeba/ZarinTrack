<?php
// =============================================
// Zarin-Track To-Do List - index.php
// Main page: shows all tasks
// =============================================

include 'db.php'; // Connect to database

// Handle DELETE request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM tasks WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Handle COMPLETE toggle
if (isset($_GET['complete'])) {
    $id = intval($_GET['complete']);
    $conn->query("UPDATE tasks SET is_done = NOT is_done WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Fetch all tasks ordered by reminder date
$result = $conn->query("SELECT * FROM tasks ORDER BY is_done ASC, reminder_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarin-Track ✿ To-Do List</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="header">
    <div class="header-inner">
        <div class="logo">
            <span class="logo-icon">✿</span>
            <h1>Zarin-Track</h1>
        </div>
        <p class="tagline">Your beautiful task companion</p>
    </div>
    <div class="petal petal-1">✿</div>
    <div class="petal petal-2">❀</div>
    <div class="petal petal-3">✾</div>
</header>

<!-- ===== ADD TASK BUTTON ===== -->
<div class="container">
    <div class="top-bar">
        <div class="stats">
            <?php
                $total = $conn->query("SELECT COUNT(*) as c FROM tasks")->fetch_assoc()['c'];
                $done  = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE is_done=1")->fetch_assoc()['c'];
                $pending = $total - $done;
            ?>
            <span class="badge badge-pink">📋 Total: <?= $total ?></span>
            <span class="badge badge-green">✅ Done: <?= $done ?></span>
            <span class="badge badge-orange">⏳ Pending: <?= $pending ?></span>
        </div>
        <a href="add_task.php" class="btn-add">+ Add New Task</a>
    </div>

    <!-- ===== TASK LIST ===== -->
    <?php if ($result->num_rows === 0): ?>
        <div class="empty-state">
            <div class="empty-icon">🌸</div>
            <p>No tasks yet! Add your first task.</p>
            <a href="add_task.php" class="btn-add">+ Add Task</a>
        </div>
    <?php else: ?>
        <div class="task-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="task-card <?= $row['is_done'] ? 'done' : '' ?> priority-<?= $row['priority'] ?>">
                    
                    <!-- Priority ribbon -->
                    <div class="priority-ribbon"><?= strtoupper($row['priority']) ?></div>

                    <div class="task-header">
                        <h3 class="task-title"><?= htmlspecialchars($row['title']) ?></h3>
                    </div>

                    <?php if (!empty($row['description'])): ?>
                        <p class="task-desc"><?= htmlspecialchars($row['description']) ?></p>
                    <?php endif; ?>

                    <!-- Reminder -->
                    <?php if (!empty($row['reminder_date'])): ?>
                        <div class="task-reminder">
                            🔔 Reminder: <strong><?= date('d M Y, h:i A', strtotime($row['reminder_date'])) ?></strong>
                        </div>
                    <?php endif; ?>

                    <!-- Category -->
                    <?php if (!empty($row['category'])): ?>
                        <span class="category-tag">🏷️ <?= htmlspecialchars($row['category']) ?></span>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="task-actions">
                        <a href="?complete=<?= $row['id'] ?>" class="btn-action btn-complete" title="<?= $row['is_done'] ? 'Mark Pending' : 'Mark Done' ?>">
                            <?= $row['is_done'] ? '↩ Undo' : '✓ Done' ?>
                        </a>
                        <a href="edit_task.php?id=<?= $row['id'] ?>" class="btn-action btn-edit">✏️ Edit</a>
                        <a href="?delete=<?= $row['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Delete this task?')">🗑️ Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <p>Made with 💗 by Zarin-Track &copy; <?= date('Y') ?></p>
</footer>

</body>
</html>

<?php
// =============================================
// Zarin-Track - edit_task.php
// Edit an existing task
// =============================================

include 'db.php';

$error = "";

// Get task ID from URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch task from database
$task = $conn->query("SELECT * FROM tasks WHERE id = $id")->fetch_assoc();

if (!$task) {
    header("Location: index.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title         = trim($_POST['title']);
    $description   = trim($_POST['description']);
    $category      = trim($_POST['category']);
    $priority      = $_POST['priority'];
    $reminder_date = $_POST['reminder_date'];

    if (empty($title)) {
        $error = "⚠️ Task title is required!";
    } else {
        // Update query using prepared statement
        $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, category=?, priority=?, reminder_date=? WHERE id=?");
        $stmt->bind_param("sssssi", $title, $description, $category, $priority, $reminder_date, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "❌ Update failed. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task — Zarin-Track</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<header class="header header-small">
    <div class="header-inner">
        <a href="index.php" class="back-link">← Back</a>
        <div class="logo">
            <span class="logo-icon">✿</span>
            <h1>Zarin-Track</h1>
        </div>
    </div>
</header>

<div class="container">
    <div class="form-card">
        <h2 class="form-title">✏️ Edit Task</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_task.php?id=<?= $id ?>">

            <div class="form-group">
                <label for="title">📌 Task Title <span class="required">*</span></label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
            </div>

            <div class="form-group">
                <label for="description">📝 Description</label>
                <textarea id="description" name="description" rows="3"><?= htmlspecialchars($task['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="category">🏷️ Category</label>
                <input type="text" id="category" name="category" value="<?= htmlspecialchars($task['category']) ?>">
            </div>

            <div class="form-group">
                <label for="priority">⚡ Priority</label>
                <select id="priority" name="priority">
                    <option value="low"    <?= $task['priority'] === 'low'    ? 'selected' : '' ?>>🟢 Low</option>
                    <option value="medium" <?= $task['priority'] === 'medium' ? 'selected' : '' ?>>🟡 Medium</option>
                    <option value="high"   <?= $task['priority'] === 'high'   ? 'selected' : '' ?>>🔴 High</option>
                </select>
            </div>

            <div class="form-group">
                <label for="reminder_date">🔔 Reminder</label>
                <input type="datetime-local" id="reminder_date" name="reminder_date"
                    value="<?= !empty($task['reminder_date']) ? date('Y-m-d\TH:i', strtotime($task['reminder_date'])) : '' ?>">
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">💾 Save Changes</button>
                <a href="index.php" class="btn-cancel">Cancel</a>
            </div>

        </form>
    </div>
</div>

<footer class="footer">
    <p>Made with 💗 by Zarin-Track &copy; <?= date('Y') ?></p>
</footer>

</body>
</html>

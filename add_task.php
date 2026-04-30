<?php
// =============================================
// Zarin-Track - add_task.php
// Form to add a new task
// =============================================

include 'db.php';

$success = "";
$error   = "";

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data and sanitize (make safe)
    $title         = trim($_POST['title']);
    $description   = trim($_POST['description']);
    $category      = trim($_POST['category']);
    $priority      = $_POST['priority'];
    $reminder_date = $_POST['reminder_date'];

    // Simple validation
    if (empty($title)) {
        $error = "⚠️ Task title is required!";
    } else {
        // Insert into database using prepared statement (safe from SQL injection)
        $stmt = $conn->prepare("INSERT INTO tasks (title, description, category, priority, reminder_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $description, $category, $priority, $reminder_date);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "❌ Something went wrong. Please try again.";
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
    <title>Add Task — Zarin-Track</title>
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
        <h2 class="form-title">🌸 Add New Task</h2>

        <!-- Show error if any -->
        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <!-- Task Form -->
        <form method="POST" action="add_task.php">

            <!-- Task Title -->
            <div class="form-group">
                <label for="title">📌 Task Title <span class="required">*</span></label>
                <input type="text" id="title" name="title" placeholder="e.g. Complete PHP assignment" required>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">📝 Description (optional)</label>
                <textarea id="description" name="description" rows="3" placeholder="Add more details..."></textarea>
            </div>

            <!-- Category -->
            <div class="form-group">
                <label for="category">🏷️ Category</label>
                <input type="text" id="category" name="category" placeholder="e.g. Study, Work, Personal">
            </div>

            <!-- Priority -->
            <div class="form-group">
                <label for="priority">⚡ Priority</label>
                <select id="priority" name="priority">
                    <option value="low">🟢 Low</option>
                    <option value="medium" selected>🟡 Medium</option>
                    <option value="high">🔴 High</option>
                </select>
            </div>

            <!-- Reminder Date & Time -->
            <div class="form-group">
                <label for="reminder_date">🔔 Set Reminder</label>
                <input type="datetime-local" id="reminder_date" name="reminder_date">
                <small class="hint">You'll see the reminder displayed on your task card.</small>
            </div>

            <!-- Submit Button -->
            <div class="form-group">
                <button type="submit" class="btn-submit">✨ Add Task</button>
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

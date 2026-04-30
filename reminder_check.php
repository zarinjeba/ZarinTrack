<?php
// reminder_check.php – Returns due reminders as JSON
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['reminders' => []]);
    exit;
}

require_once 'db.php';
$uid = $_SESSION['user_id'];

// Find tasks where reminder_at has passed and not yet sent
$result = $conn->query(
    "SELECT id, title FROM tasks 
     WHERE user_id=$uid 
       AND status='pending'
       AND reminder_at IS NOT NULL
       AND reminder_at <= NOW()
       AND reminder_sent = 0"
);

$reminders = [];
while ($row = $result->fetch_assoc()) {
    $reminders[] = ['id' => $row['id'], 'title' => $row['title']];
    // Mark as sent so it doesn't fire again
    $conn->query("UPDATE tasks SET reminder_sent=1 WHERE id={$row['id']}");
}

echo json_encode(['reminders' => $reminders]);
?>

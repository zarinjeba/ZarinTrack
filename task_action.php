<?php
// task_action.php – Mark Done / Undo / Delete
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit; }
require_once 'db.php';

$uid    = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);

if ($id && $action) {
    switch ($action) {
        case 'done':
            $conn->query("UPDATE tasks SET status='done', completed_at=NOW() WHERE id=$id AND user_id=$uid");
            header("Location: index.php?msg=task_done");
            break;
        case 'undo':
            $conn->query("UPDATE tasks SET status='pending', completed_at=NULL WHERE id=$id AND user_id=$uid");
            header("Location: index.php");
            break;
        case 'delete':
            $conn->query("DELETE FROM tasks WHERE id=$id AND user_id=$uid");
            header("Location: index.php?msg=task_deleted");
            break;
        default:
            header("Location: index.php");
    }
} else {
    header("Location: index.php");
}
exit;
?>

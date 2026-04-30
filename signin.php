<?php
// signin.php – Login Handler
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields!';
    } else {
        $stmt = $conn->prepare("SELECT id,username,password,avatar FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']     = $row['id'];
                $_SESSION['user_name']   = $row['username'];
                $_SESSION['user_avatar'] = $row['avatar'];
                header("Location: index.php");
                exit;
            } else {
                $error = 'Wrong password! Try again 😅';
            }
        } else {
            $error = 'No account found with that email!';
        }
    }
}

include 'signin.html';
?>

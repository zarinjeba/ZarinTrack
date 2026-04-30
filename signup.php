<?php
// signup.php – Registration Handler
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $avatar   = trim($_POST['avatar'] ?? '🦊');

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'That doesn\'t look like a valid email!';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? OR username=?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Email or username already taken!';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt2  = $conn->prepare("INSERT INTO users (username,email,password,avatar) VALUES (?,?,?,?)");
            $stmt2->bind_param("ssss", $username, $email, $hashed, $avatar);
            if ($stmt2->execute()) {
                $_SESSION['user_id']       = $conn->insert_id;
                $_SESSION['user_name']     = $username;
                $_SESSION['user_avatar']   = $avatar;
                header("Location: index.php");
                exit;
            } else {
                $error = 'Oops! Something went wrong. Try again!';
            }
        }
    }
}

include 'signup.html';
?>

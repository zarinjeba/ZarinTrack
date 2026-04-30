<?php
// =============================================
// Zarin-Track - db.php
// Database Connection File
// =============================================

$host     = "localhost";   // Your database host
$username = "root";        // Your database username
$password = "";            // Your database password
$database = "zarin_track"; // Your database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='font-family:sans-serif; background:#ffe4f0; color:#c0006b; padding:30px; margin:40px auto; max-width:500px; border-radius:16px; text-align:center;'>
        <h2>⚠️ Database Connection Failed</h2>
        <p>" . $conn->connect_error . "</p>
        <p><strong>Steps to fix:</strong><br>
        1. Open XAMPP and start Apache + MySQL<br>
        2. Go to <a href='http://localhost/phpmyadmin'>phpMyAdmin</a><br>
        3. Run the SQL from <code>database.sql</code>
        </p>
    </div>
    ");
}
?>

<?php
// ============================================================
// config.php - Database Connection
// ============================================================
define('DB_HOST',     'localhost');
define('DB_USER',     'root');
define('DB_PASSWORD', '');
define('DB_NAME',     'student_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if (!$conn) {
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;">
        <h2 style="color:#dc3545;">&#9888; Database Connection Failed</h2>
        <p>Error: ' . mysqli_connect_error() . '</p>
        <p>Make sure XAMPP MySQL is running and <strong>student_db</strong> is imported.</p>
    </div>');
}
mysqli_set_charset($conn, 'utf8mb4');
?>
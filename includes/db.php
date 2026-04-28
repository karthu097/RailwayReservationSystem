<?php
// ============================================================
// Database Connection
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'railway');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:sans-serif;color:red;padding:20px;">
            <h2>Database Connection Failed</h2>
            <p>' . mysqli_connect_error() . '</p>
            <p>Please ensure MySQL is running and the <strong>railway</strong> database exists.</p>
         </div>');
}

mysqli_set_charset($conn, 'utf8mb4');

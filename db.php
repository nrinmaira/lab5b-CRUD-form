<?php
// Database connection (default XAMPP settings)
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "Lab_5b";

// Make MySQL errors throw exceptions (so duplicate matric can be caught)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

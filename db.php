<?php
// db.php - central database connection

$host = "localhost";
$user = "root";         // default for XAMPP
$pass = "Arsh@5911";             // default for XAMPP (no password)
$dbname = "user_tracking";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

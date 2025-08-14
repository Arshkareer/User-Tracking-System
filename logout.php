<?php
session_start();
include 'db.php';

// Get session data
$user_id = $_SESSION['user_id'] ?? null;
$login_time = $_SESSION['login_time'] ?? null;
$logout_time = date("Y-m-d H:i:s");

if ($user_id && $login_time) {
    // Calculate duration in minutes
    $duration = round((strtotime($logout_time) - strtotime($login_time)) / 60);

    // Update the last login_logout_log row for this user
    $stmt = $conn->prepare("UPDATE login_logout_log 
                            SET logout_time = ?, duration_minutes = ? 
                            WHERE user_id = ? 
                            ORDER BY id DESC 
                            LIMIT 1");
    $stmt->bind_param("sii", $logout_time, $duration, $user_id);
    $stmt->execute();
}

// Destroy session
session_unset();
session_destroy();

// Redirect to login
header("Location: login.php");
exit;
?>

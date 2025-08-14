<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit("Not logged in.");
}

$user_id = $_SESSION['user_id'];
$action_type = $_POST['action_type'] ?? null;
$timestamp = date("Y-m-d H:i:s");

if ($action_type === 'button_click') {
    $button_id = $_POST['button_id'] ?? 'unknown';
    $click_type = $_POST['click_type'] ?? 'single';

    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action_type, button_id, click_type, timestamp) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $action_type, $button_id, $click_type, $timestamp);
    $stmt->execute();

} elseif ($action_type === 'theme_toggle') {
    $theme_mode = $_POST['theme_mode'] ?? 'light';

    $stmt = $conn->prepare("INSERT INTO theme_log (user_id, theme_mode, timestamp) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $theme_mode, $timestamp);
    $stmt->execute();
} else {
    http_response_code(400);
    echo "Invalid action type.";
}
?>

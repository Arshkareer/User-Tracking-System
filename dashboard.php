<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get username
$res = $conn->query("SELECT username FROM users WHERE id = $user_id");
$user = $res->fetch_assoc();
$username = $user['username'];

// Get roles
$roles = [];
$role_query = $conn->query("SELECT r.role_name 
                            FROM roles r 
                            JOIN user_roles ur ON r.id = ur.role_id 
                            WHERE ur.user_id = $user_id");

while ($r = $role_query->fetch_assoc()) {
    $roles[] = $r['role_name'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    
    <script src="js/track.js" defer></script>
</head>
<body class="light">
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>Your Roles: <?php echo implode(', ', $roles); ?></p>

        <button id="btn-profile">View Profile</button>
        <button id="btn-settings">Settings</button>
        <button id="btn-help">Help</button>

        <br><br>
        <button id="themeToggle">Toggle Theme</button>
        <br><br>

        <form action="logout.php" method="post">
    <button type="submit">Logout</button>
</form>

    </div>
</body>
</html>

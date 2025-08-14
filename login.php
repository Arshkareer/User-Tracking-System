<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Check if user exists
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $hashed_password);
        $stmt->fetch();

        

    // 🔍 Add this block for debugging
    echo "Typed password: $password<br>";
    echo "Hashed from DB: $hashed_password<br>";

        
        // Check password
        if (password_verify($password, $hashed_password)) {
            $_SESSION["user_id"] = $user_id;
            $_SESSION["login_time"] = date("Y-m-d H:i:s");



            

            // Track login (optional)
            $track_stmt = $conn->prepare("INSERT INTO user_activity (user_id, activity_type, timestamp) VALUES (?, 'login', NOW())");
            $track_stmt->bind_param("i", $user_id);
            $track_stmt->execute();

            // Check if user is Admin
            $role_stmt = $conn->prepare("SELECT role_id FROM user_roles WHERE user_id = ? AND role_id = 4");
            $role_stmt->bind_param("i", $user_id);
            $role_stmt->execute();
            $role_stmt->store_result();

            if ($role_stmt->num_rows > 0) {
                header("Location: admin.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            $error = "❌ Incorrect password.";
        }
    } else {
        $error = "❌ Username not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - User Tracker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="post" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <?php if (!empty($error)) : ?>
            <p style="color:red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </form>
</div>
</body>
</html>

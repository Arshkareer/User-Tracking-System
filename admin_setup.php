<?php
include 'db.php';

// First, get admin user ID
$get_id = $conn->prepare("SELECT id FROM users WHERE username = 'admin'");
$get_id->execute();
$get_id->store_result();
$get_id->bind_result($admin_id);
$get_id->fetch();

// Step 1: Delete role references FIRST
if ($admin_id) {
    $conn->query("DELETE FROM user_roles WHERE user_id = $admin_id");
}

// Step 2: Now safely delete the user
$conn->query("DELETE FROM users WHERE username = 'admin'");

// Step 3: Create new admin
$hashedPassword = password_hash("admin123", PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES ('admin', ?)");
$stmt->bind_param("s", $hashedPassword);
$stmt->execute();
$new_admin_id = $stmt->insert_id;

// Step 4: Assign admin role
$role_stmt = $conn->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, 4)");
$role_stmt->bind_param("i", $new_admin_id);
$role_stmt->execute();

echo "✅ Admin recreated. Username: admin, Password: admin123, ID: $new_admin_id";
?>

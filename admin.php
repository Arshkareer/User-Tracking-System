<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['user_id'];

// Verify if current user is an Admin
$check_admin = $conn->prepare("SELECT * FROM user_roles WHERE user_id = ? AND role_id = 4");
$check_admin->bind_param("i", $admin_id);
$check_admin->execute();
$check_admin->store_result();

if ($check_admin->num_rows === 0) {
    echo "Access denied. Admins only.";
    exit;
}

// Handle role assignment
if (isset($_POST['assign_role'])) {
    $user_id = $_POST['user_id'];
    $role_id = $_POST['role_id'];

    // Avoid duplicate assignments
    $exists = $conn->prepare("SELECT * FROM user_roles WHERE user_id = ? AND role_id = ?");
    $exists->bind_param("ii", $user_id, $role_id);
    $exists->execute();
    $exists->store_result();

    if ($exists->num_rows === 0) {
        $assign = $conn->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)");
        $assign->bind_param("ii", $user_id, $role_id);
        $assign->execute();
    }
}

// Handle deletion of user

if (isset($_POST['delete_user'])) {
    $del_user_id = intval($_POST['del_user_id']);
    $admin_id = $_SESSION['user_id'];

    // Step 1: Delete dependent records first (due to FK constraints)
    $conn->query("DELETE FROM activity_log WHERE user_id = $del_user_id");
    $conn->query("DELETE FROM login_logout_log WHERE user_id = $del_user_id");
    $conn->query("DELETE FROM theme_log WHERE user_id = $del_user_id");
    $conn->query("DELETE FROM user_roles WHERE user_id = $del_user_id");
    $conn->query("DELETE FROM user_activity WHERE user_id = $del_user_id"); // this will auto-delete if ON DELETE CASCADE

    // Step 2: Delete from users
    $conn->query("DELETE FROM users WHERE id = $del_user_id");

    // Step 3: Track deletion by admin
    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action_type, button_id, click_type, timestamp) VALUES (?, 'delete_user', ?, 'single', NOW())");
    $btn_id = "delete_user_" . $del_user_id;
    $stmt->bind_param("is", $admin_id, $btn_id);
    $stmt->execute();

    // Step 4: Redirect with message
    header("Location: admin.php?msg=User+Deleted");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/track.js" defer></script>

</head>
<body>
    <h2>Admin Panel</h2>

    <h3>All Users</h3>
    <table border="1">
        <tr>
            <th>ID</th><th>Username</th><th>Roles</th><th>Assign Role</th><th>Delete</th>
        </tr>
        <?php
        $users = $conn->query("SELECT * FROM users");
        while ($u = $users->fetch_assoc()) {
            $uid = $u['id'];
            echo "<tr>";
            echo "<td>{$uid}</td>";
            echo "<td>{$u['username']}</td>";

            // Get roles
            $role_q = $conn->query("SELECT role_name FROM roles 
                                    JOIN user_roles ON roles.id = user_roles.role_id 
                                    WHERE user_roles.user_id = $uid");
            $role_list = [];
            while ($r = $role_q->fetch_assoc()) $role_list[] = $r['role_name'];
            echo "<td>" . implode(', ', $role_list) . "</td>";

            // Assign role
            echo "<td>
                <form method='POST'>
                    <input type='hidden' name='user_id' value='$uid'>
                    <select name='role_id'>";
            $role_options = $conn->query("SELECT * FROM roles");
            while ($role = $role_options->fetch_assoc()) {
                echo "<option value='{$role['id']}'>{$role['role_name']}</option>";
            }
            echo "</select>
                    <button type='submit' name='assign_role'>Assign</button>
                </form>
            </td>";

            // Delete user
            echo "<td>
                <form method='POST' onsubmit=\"return confirm('Delete this user?');\">
                    <input type='hidden' name='del_user_id' value='$uid'>
                    <button type='submit' name='delete_user'>Delete</button>
                </form>
            </td>";

            echo "</tr>";
        }
        ?>
    </table>

    <h3>Login/Logout Logs</h3>
    <table border="1">
        <tr><th>User</th><th>Login Time</th><th>Logout Time</th><th>Duration (mins)</th></tr>
        <?php
        $logs = $conn->query("SELECT u.username, l.login_time, l.logout_time, l.duration_minutes 
                              FROM login_logout_log l 
                              JOIN users u ON l.user_id = u.id 
                              ORDER BY l.login_time DESC");
        while ($log = $logs->fetch_assoc()) {
            echo "<tr>
                    <td>{$log['username']}</td>
                    <td>{$log['login_time']}</td>
                    <td>{$log['logout_time']}</td>
                    <td>{$log['duration_minutes']}</td>
                  </tr>";
        }
        ?>
    </table>

    <h3>Activity Log (Clicks, Deletions, Toggles)</h3>
    <table border="1">
        <tr><th>User</th><th>Action</th><th>Button ID</th><th>Type</th><th>Timestamp</th></tr>
        <?php
        $acts = $conn->query("SELECT a.*, u.username 
                              FROM activity_log a 
                              JOIN users u ON a.user_id = u.id 
                              ORDER BY a.timestamp DESC");
        while ($act = $acts->fetch_assoc()) {
            echo "<tr>
                    <td>{$act['username']}</td>
                    <td>{$act['action_type']}</td>
                    <td>{$act['button_id']}</td>
                    <td>{$act['click_type']}</td>
                    <td>{$act['timestamp']}</td>
                  </tr>";
        }
        ?>
    </table>

    <br><br>
    <a href="dashboard.php">Back to Dashboard</a> | <a href="logout.php">Logout</a>
</body>
</html>

<?php
include('guard_admin.php');
include('header.php');
include('connection.php');
if (isset($_GET['action']) && isset($_GET['id'])) {
    $user_id = mysqli_real_escape_string($condb, $_GET['id']);
    $action = $_GET['action'];
    
    if ($action === 'block') {
        $new_status = 'blocked';
        $message = "User has been blocked successfully.";
    } elseif ($action === 'unblock') {
        $new_status = 'active';
        $message = "User has been unblocked successfully.";
    } else {
        $message = "Invalid action.";
    }
    
    if (isset($new_status)) {
        $query = "UPDATE user SET status = ? WHERE user_id = ?";
        $stmt = mysqli_prepare($condb, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $new_status, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('$message'); window.location.href='users.php';</script>";
        } else {
            echo "<script>alert('Failed to update user status.'); window.location.href='users.php';</script>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<article>
    <div style="max-width: 1200px; margin: 20px auto; padding: 20px;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #1f1f1fff; margin-bottom: 10px;">Manage Users</h1>
            <p style="color: #666; font-size: 1.1em;">List of all user accounts on the website</p>
        </div>
        <?php
        $query_users = "SELECT user_id, user_name, date_joined, status FROM user ORDER BY date_joined DESC";
        $result_users = mysqli_query($condb, $query_users);
        if (mysqli_num_rows($result_users) > 0) {
            echo "<table style='width: 100%; border-collapse: collapse; text-align: left; background-color: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;'>";
            echo "<thead style='background-color: #1f1f1fff; color: white;'>";
            echo "<tr>
                    <th style='padding: 15px;'>User ID</th>
                    <th style='padding: 15px;'>Name</th>
                    <th style='padding: 15px;'>Date Joined</th>
                    <th style='padding: 15px;'>Status</th>
                    <th style='padding: 15px; text-align: center;'>Action</th>
                  </tr>";
            echo "</thead>";
            echo "<tbody>";
            while ($row = mysqli_fetch_assoc($result_users)) {
                $status_color = $row['status'] === 'active' ? '#3cb371' : '#b22222';
                $status_text = ucfirst($row['status']);
                echo "<tr style='border-bottom: 1px solid #eee;'>";
                echo "<td style='padding: 15px; font-weight: bold;'>" . htmlspecialchars($row['user_id']) . "</td>";
                echo "<td style='padding: 15px;'>" . htmlspecialchars($row['user_name']) . "</td>";
                echo "<td style='padding: 15px; color: #555;'>" . date('M d, Y g:i A', strtotime($row['date_joined'])) . "</td>";
                echo "<td style='padding: 15px;'><span style='color: $status_color; font-weight: bold;'>$status_text</span></td>";
                echo "<td style='padding: 15px; text-align: center;'>";
                if ($row['status'] === 'active') {
                    echo "<a href='users.php?action=block&id=" . $row['user_id'] . "' 
                           style='padding: 8px 16px; background-color: #b22222; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold; display: inline-block;'
                           onclick='return confirm(\"Are you sure you want to block this user? They will be logged out immediately.\")'>
                           Block User
                         </a>";
                } else {
                    echo "<a href='users.php?action=unblock&id=" . $row['user_id'] . "' 
                           style='padding: 8px 16px; background-color: #3cb371; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold; display: inline-block;'
                           onclick='return confirm(\"Are you sure you want to unblock this user?\")'>
                           Unblock User
                         </a>";
                }
                echo "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<div style='text-align: center; padding: 40px; background: white; border: 2px dashed #e1b47aff; border-radius: 10px;'>
                    <h3 style='color: #666; margin-bottom: 10px;'>No Users Found</h3>
                    <p style='color: #999; margin: 0;'>No user accounts exist in the system.</p>
                  </div>";
        }
        ?>
    </div>
</article>
<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>
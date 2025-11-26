<?php
include('guard_admin.php');
include('connection.php');
if (empty($_GET['id']) || !is_numeric($_GET['id']) || empty($_GET['action'])) {
    die("<script>alert('Invalid request.'); window.location.href='verify_comm.php';</script>");
}
$post_id = (int)$_GET['id'];
$action = $_GET['action'];
if (!in_array($action, ['approve', 'reject'])) {
    die("<script>alert('Invalid action.'); window.location.href='verify_comm.php';</script>");
}
$new_status = $action === 'approve' ? 'verified' : 'rejected';
$query = "UPDATE community_posts SET status = ? WHERE post_id = ?";
$stmt = mysqli_prepare($condb, $query);
mysqli_stmt_bind_param($stmt, 'si', $new_status, $post_id);
if (mysqli_stmt_execute($stmt)) {
    $action_text = $action === 'approve' ? 'approved' : 'rejected';
    echo "<script>alert('Post has been {$action_text} successfully.'); window.location.href='verify_comm.php';</script>";
} else {
    echo "<script>alert('Failed to update post status. Please try again.'); window.location.href='verify_comm.php';</script>";
}
mysqli_stmt_close($stmt);
mysqli_close($condb);
?>
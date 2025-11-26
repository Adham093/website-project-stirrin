<?php
session_start();
include('connection.php');

if (!isset($_SESSION['user_lvl']) || $_SESSION['user_lvl'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

if (isset($_SESSION['id'])) {
    $admin_id = $_SESSION['id'];
    $query = "SELECT status FROM user WHERE user_id = ?";
    $stmt = mysqli_prepare($condb, $query);
    mysqli_stmt_bind_param($stmt, 's', $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if ($user && $user['status'] === 'blocked') {
        session_destroy();
        echo "<script>alert('Your admin account has been blocked.'); window.location.href='admin_login.php';</script>";
        exit();
    }
}
?>
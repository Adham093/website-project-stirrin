<?php
session_start();
include('connection.php');

if (!isset($_SESSION['user_lvl']) || $_SESSION['user_lvl'] !== 'user') {
    header("Location: user_login.php");
    exit();
}

if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id'];
    $query = "SELECT status FROM user WHERE user_id = ?";
    $stmt = mysqli_prepare($condb, $query);
    mysqli_stmt_bind_param($stmt, 's', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    if ($user && $user['status'] === 'blocked') {
        session_destroy();
        echo "<script>alert('You have been blocked from accessing this website.'); window.location.href='user_login.php';</script>";
        exit();
    }
}
?>
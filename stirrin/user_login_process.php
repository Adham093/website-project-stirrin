<?php
session_start();
if(!empty($_POST['id']) and !empty($_POST['password'])) {
    include ('connection.php');
    $user_id = $_POST['id'];
    $password = $_POST['password'];
    $query_login = "SELECT user_id, user_name, user_pswd, status FROM user WHERE user_id = ? AND user_pswd = ?";
    $stmt = mysqli_prepare($condb, $query_login);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ss', $user_id, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if(mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if ($user['status'] === 'blocked') {
                die("<script>alert('You have been blocked from accessing this website. Please contact administrator.'); window.location.href='user_login.php';</script>");
            }
            $_SESSION['id'] = $user['user_id'];
            $_SESSION['user_lvl'] = 'user';
            $_SESSION['user_name'] = $user['user_name'];
            echo "<script>alert('Login successful! Welcome back, " . $user['user_name'] . "'); window.location.href='index.php';</script>";
        } else {
            die("<script>alert('Login Failed: Invalid ID or Password');
            window.location.href='user_login.php';</script>");
        }
        mysqli_stmt_close($stmt);
    } else {
        die("<script>alert('Database Error during preparation.');
        window.location.href='user_login.php';</script>");
    }
} else {
    die("<script>alert('Please enter your ID and password');
    window.location.href='user_login.php';</script>");
} 
?>
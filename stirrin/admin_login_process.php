<?php
session_start();

if(!empty($_POST['id']) and !empty($_POST['password'])) {
    include ('connection.php');

    // Use prepared statements to prevent SQL Injection
    $query_login="SELECT admin_id FROM admin WHERE admin_id = ? AND admin_pswd = ?";
    $stmt = mysqli_prepare($condb, $query_login);

    if ($stmt) {
        // Bind parameters: 'ss' means two string parameters
        mysqli_stmt_bind_param($stmt, 'ss', $_POST['id'], $_POST['password']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result) == 1) {
            $m = mysqli_fetch_array($result);

            $_SESSION['id'] = $m['admin_id'];
            $_SESSION['user_lvl'] = 'admin';

            echo "<script>window.location.href='index.php';</script>";
        } else {
            die("<script>alert('Login Failed: Invalid ID or Password');
            window.location.href='admin_login.php';</script>");
        }
        mysqli_stmt_close($stmt);
    } else {
        die("<script>alert('Database Error during preparation.');
        window.location.href='admin_login.php';</script>");
    }
} else {
    die("<script>alert('Please enter your ID and password');
    window.location.href='admin_login.php';</script>");
} 
?>
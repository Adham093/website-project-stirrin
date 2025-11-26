<?php
session_start();
if(!empty($_POST)) {
    include('connection.php');
    $user_id = trim($_POST['id']);
    $user_name = trim($_POST['name']);
    $password = trim($_POST['password']);
    if (strlen($user_id) < 5 || strlen($user_id) > 20 || !ctype_alnum($user_id)) {
        die ("<script>alert ('Error on User ID: Must be 5 to 20 characters long and contain only letters and numbers.');
        window.location.href='user_signup.php';</script>");
    }
    $safe_name = mysqli_real_escape_string($condb, $user_name);
    $safe_id = mysqli_real_escape_string($condb, $user_id);
    $safe_pswd = mysqli_real_escape_string($condb, $password);
    $sql_store="INSERT into user
    (user_name, user_id, user_pswd)
    values
    ('$safe_name', '$safe_id', '$safe_pswd')";
    $do_query = mysqli_query($condb, $sql_store);
    if($do_query) {
        echo "<script>alert('Signup Successful. Please log in.');
        window.location.href='user_login.php';</script>";
    } else {
        echo "<script>alert('Signup Failed. User ID may already be taken.');
        window.location.href='user_signup.php';</script>";
    }
} else {
    echo "<script>alert('Please complete the form');
    window.location.href='user_signup.php';</script>";
}
?>
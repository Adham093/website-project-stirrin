<?php
session_start();
include('guard_admin.php');
include('connection.php');
if (empty($_GET['id']) || empty($_GET['action'])) {
    die("<script>alert('Error: Missing required recipe ID or action.');
    window.location.href='verify_recipe.php';</script>"); 
}
$recipe_id = (int)$_GET['id'];
$action = trim($_GET['action']);
if ($action === 'approve') {
    $status = 'verified';
    $success_message = 'Recipe successfully approved and published!';
    $error_message = 'Failed to approve recipe.';
} elseif ($action === 'reject') {
    $status = 'rejected';
    $success_message = 'Recipe successfully rejected.';
    $error_message = 'Failed to reject recipe.';
} else {
    die("<script>alert('Error: Invalid verification action submitted.');
    window.location.href='verify_recipe.php';</script>");
}
$sql_update = "UPDATE recipe SET status = ? WHERE recipe_id = ?";
$stmt = mysqli_prepare($condb, $sql_update);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'si', $status, $recipe_id);
    $success = mysqli_stmt_execute($stmt);
    if ($success) {
        echo "<script>alert('{$success_message}');
        window.location.href='verify_recipe.php';</script>";
    } else {
        error_log("Database Error updating recipe status: " . mysqli_stmt_error($stmt));
        echo "<script>alert('{$error_message} Please check the logs.');
        window.location.href='verify_recipe.php';</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    error_log("Database Error preparing statement: " . mysqli_error($condb));
    echo "<script>alert('Critical Database Error during processing.');
    window.location.href='verify_recipe.php';</script>";
}
mysqli_close($condb); ?>
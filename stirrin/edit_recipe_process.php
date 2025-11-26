<?php
session_start();
include('guard_user.php'); 
include('connection.php');

if (empty($_POST['recipe_id']) || empty($_POST['title']) || empty($_POST['description']) || empty($_POST['ingredients']) || empty($_POST['instructions'])) {
    die("<script>alert('Error: All fields are required for recipe editing.');
    window.location.href='myrecipes.php';</script>");
}

$recipe_id = (int)$_POST['recipe_id'];
$user_id = $_SESSION['id'];
$title = trim($_POST['title']);
$description = trim($_POST['description']);

$ingredients_list = array_filter(explode("\n", $_POST['ingredients']), 'trim');
$instructions_list = array_filter(explode("\n", $_POST['instructions']), 'trim');

$ingredients_combined = implode("\n", $ingredients_list);
$instructions_combined = implode("\n", $instructions_list);

if (empty($ingredients_list) || empty($instructions_list)) {
    die("<script>alert('Error: Please ensure ingredients and steps are listed on separate lines.');
    window.location.href='edit_recipe.php?id={$recipe_id}';</script>");
}

$sql_owner_check = "SELECT user_id FROM recipe WHERE recipe_id = ?";
$stmt_owner = mysqli_prepare($condb, $sql_owner_check);

if (!$stmt_owner) throw new Exception("Error preparing owner check query: " . mysqli_error($condb));
mysqli_stmt_bind_param($stmt_owner, 'i', $recipe_id);
mysqli_stmt_execute($stmt_owner);
$result_owner = mysqli_stmt_get_result($stmt_owner);
$recipe_owner = mysqli_fetch_assoc($result_owner);
mysqli_stmt_close($stmt_owner);

if (!$recipe_owner || $recipe_owner['user_id'] !== $user_id) {
    die("<script>alert('Error: You are not authorized to edit this recipe.');
    window.location.href='myrecipes.php';</script>");
}

mysqli_autocommit($condb, false);
try {
    $sql_update_recipe = "
        UPDATE recipe 
        SET 
            title = ?, 
            description = ?, 
            ingredients = ?,  
            instructions = ?, 
            status = 'pending' 
        WHERE 
            recipe_id = ? AND user_id = ?
    ";
    
    $stmt_update_recipe = mysqli_prepare($condb, $sql_update_recipe);
    if (!$stmt_update_recipe) throw new Exception("Error preparing update query: " . mysqli_error($condb));
    
    mysqli_stmt_bind_param(
        $stmt_update_recipe, 
        'ssssis', 
        $title, 
        $description, 
        $ingredients_combined,   
        $instructions_combined,  
        $recipe_id, 
        $user_id
    );
    
    if (!mysqli_stmt_execute($stmt_update_recipe)) {
        throw new Exception("Error updating main recipe record: " . mysqli_stmt_error($stmt_update_recipe));
    }
    mysqli_stmt_close($stmt_update_recipe);
    
    echo "<script>alert('Recipe updated successfully! It is now pending re-verification.');
    window.location.href='view_recipe.php?id={$recipe_id}';</script>";


} catch (Exception $e) {
    mysqli_rollback($condb);
    
    error_log("Recipe Edit Error: " . $e->getMessage());

    die("<script>alert('Error saving changes. All data has been rolled back. Error: " . addslashes($e->getMessage()) . "');
    window.location.href='edit_recipe.php?id={$recipe_id}';</script>");
}
mysqli_autocommit($condb, true); 
?>
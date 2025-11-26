<?php
include('guard_user.php');
include('connection.php');

if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<script>alert('Invalid recipe ID.'); window.location.href='myrecipes.php';</script>");
}

$recipe_id = (int)$_GET['id'];
$user_id = $_SESSION['id'];

$sql_check_owner = "SELECT recipe_id FROM recipe WHERE recipe_id = ? AND user_id = ?";
$stmt_check = mysqli_prepare($condb, $sql_check_owner);

if (!$stmt_check) {
    error_log("SQL Prepare Error (Owner Check): " . mysqli_error($condb));
    die("<script>alert('Database Error during security check. Check PHP error log.'); window.location.href='myrecipes.php';</script>");
}

mysqli_stmt_bind_param($stmt_check, 'is', $recipe_id, $user_id);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);
$recipe_exists = mysqli_fetch_assoc($result_check);
mysqli_stmt_close($stmt_check);

if (!$recipe_exists) {
    die("<script>alert('Error: Recipe not found or access denied (ownership check failed).'); window.location.href='myrecipes.php';</script>");
}

mysqli_begin_transaction($condb);

try {
    $sql_delete_ingredients = "DELETE FROM ingredients WHERE recipe_id = ?";
    $stmt_ing = mysqli_prepare($condb, $sql_delete_ingredients);
    if ($stmt_ing) {
        mysqli_stmt_bind_param($stmt_ing, 'i', $recipe_id);
        mysqli_stmt_execute($stmt_ing);
        mysqli_stmt_close($stmt_ing);
    }

    $sql_delete_steps = "DELETE FROM steps WHERE recipe_id = ?";
    $stmt_steps = mysqli_prepare($condb, $sql_delete_steps);
    if ($stmt_steps) {
        mysqli_stmt_bind_param($stmt_steps, 'i', $recipe_id);
        mysqli_stmt_execute($stmt_steps);
        mysqli_stmt_close($stmt_steps);
    } 

    $sql_delete_recipe = "DELETE FROM recipe WHERE recipe_id = ? AND user_id = ?";
    $stmt_recipe = mysqli_prepare($condb, $sql_delete_recipe);
    if (!$stmt_recipe) throw new Exception("Error preparing recipe deletion.");
    mysqli_stmt_bind_param($stmt_recipe, 'is', $recipe_id, $user_id);
    mysqli_stmt_execute($stmt_recipe);
    mysqli_stmt_close($stmt_recipe);

    mysqli_commit($condb);
   
    echo "<script>alert('Recipe deleted successfully!');
    window.location.href='myrecipes.php';</script>";

} catch (Exception $e) {
    mysqli_rollback($condb);
    
    error_log("Recipe Deletion Error: " . $e->getMessage());

    die("<script>alert('Error deleting recipe. Data rollback performed.');
    window.location.href='myrecipes.php';</script>");
}

mysqli_close($condb);
?>
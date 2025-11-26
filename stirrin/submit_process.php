<?php
include('guard_user.php');
include('connection.php');
$target_dir = "uploads/recipes/"; 
if (empty($_POST['title']) || empty($_POST['description']) || empty($_POST['ingredients']) || empty($_POST['instructions']) || empty($_POST['category_name'])) {
    die("<script>alert('Please complete all required fields.');
    window.location.href='submit.php';</script>");
}
$user_id = $_SESSION['id'];
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$ingredients = trim($_POST['ingredients']);
$instructions = trim($_POST['instructions']);
$category_name = trim($_POST['category_name']);
$unique_name = null;
$file_ext = null;
$file_uploaded = isset($_FILES['recipe_image']) && !empty($_FILES['recipe_image']['name']);

if ($file_uploaded) {
    $error_code = $_FILES['recipe_image']['error'];
    if ($error_code !== UPLOAD_ERR_OK) {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'Image file is too large (exceeds server max size).',
            UPLOAD_ERR_FORM_SIZE => 'Image file is too large (exceeds form max size).',
            UPLOAD_ERR_PARTIAL => 'Image file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was selected for upload.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder for uploads.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
        ];
        $specific_error = $error_messages[$error_code] ?? 'An unknown upload error occurred.';
        die("<script>alert('Upload Error: ' + '{$specific_error}');
        window.location.href='submit.php';</script>");
    }
    $file_tmp_name = $_FILES['recipe_image']['tmp_name'];
    $file_name = basename($_FILES['recipe_image']['name']);
    $file_size = $_FILES['recipe_image']['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = array('jpg', 'jpeg', 'png');
    if (!in_array($file_ext, $allowed_ext)) {
        die("<script>alert('Error: Only JPG, JPEG, and PNG files are allowed.');
        window.location.href='submit.php';</script>");
    }
    if ($file_size > 2097152) { 
        die("<script>alert('Error: File size must be less than 2MB (Custom Limit).');
        window.location.href='submit.php';</script>");
    }
    $unique_name = $user_id . '_' . time() . '.' . $file_ext;
    $target_file = $target_dir . $unique_name;
    if (!move_uploaded_file($file_tmp_name, $target_file)) {
        die("<script>alert('Error: Failed to move uploaded file. Check uploads/recipes/ folder exists and has write permissions.');
        window.location.href='submit.php';</script>");
    }
} else {
    die("<script>alert('Error: Please select a recipe image to upload.');
    window.location.href='submit.php';</script>");
}
mysqli_begin_transaction($condb);

try {
    $sql_insert_recipe = "INSERT INTO recipe (title, description, ingredients, instructions, user_id, category_name, status, date_submitted) 
                      VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())";
    $stmt_recipe = mysqli_prepare($condb, $sql_insert_recipe);
    if (!$stmt_recipe) {
        throw new Exception("Error preparing recipe insertion: " . mysqli_error($condb));
    }
    mysqli_stmt_bind_param($stmt_recipe, 'ssssss', 
        $title, 
        $description, 
        $ingredients, 
        $instructions,
        $user_id,  
        $category_name 
    );
    if (!mysqli_stmt_execute($stmt_recipe)) {
        throw new Exception("Error executing recipe insertion: " . mysqli_stmt_error($stmt_recipe));
    }
    $recipe_id = mysqli_insert_id($condb);
    mysqli_stmt_close($stmt_recipe);
    $sql_insert_image = "INSERT INTO recipe_images (recipe_id, image_path, type) 
                         VALUES (?, ?, ?)";
                         
    $stmt_image = mysqli_prepare($condb, $sql_insert_image);
    if (!$stmt_image) {
        throw new Exception("Error preparing image insertion: " . mysqli_error($condb));
    }
    $image_path = $target_dir . $unique_name;
    mysqli_stmt_bind_param($stmt_image, 'iss', 
        $recipe_id, 
        $image_path, 
        $file_ext
    );
    if (!mysqli_stmt_execute($stmt_image)) {
        throw new Exception("Error executing image insertion: " . mysqli_stmt_error($stmt_image));
    }
    mysqli_stmt_close($stmt_image);
    mysqli_commit($condb);
    echo "<script>alert('Recipe and image submitted successfully! It is now pending administrator review.');
    window.location.href='myrecipes.php';</script>";

} catch (Exception $e) {
    mysqli_rollback($condb);
    error_log("Full Submission Error (Transaction Rolled Back): " . $e->getMessage());
    if ($unique_name && file_exists($target_dir . $unique_name)) {
        unlink($target_dir . $unique_name);
        error_log("Clean-up: Deleted uploaded file {$unique_name} due to database error.");
    }
    die("<script>alert('Critical Submission Error. Data was not saved. Please try again.');
    window.location.href='submit.php';</script>");
}
mysqli_close($condb);
?>
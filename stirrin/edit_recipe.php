<?php
include('guard_user.php'); // Restrict to logged-in users
include('header.php');
include('connection.php');

// 1. Validate ID and Fetch Recipe Data
if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<script>alert('Invalid recipe ID provided.'); window.location.href='myrecipes.php';</script>");
}

$recipe_id = (int)$_GET['id'];
$recipe_data = null;

// Fetch main recipe data and owner ID
$sql = "SELECT * FROM recipe WHERE recipe_id = ?";
$stmt = mysqli_prepare($condb, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $recipe_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $recipe_data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

// Check if recipe exists and if the logged-in user is the owner
if (!$recipe_data) {
    die("<script>alert('Recipe not found.'); window.location.href='myrecipes.php';</script>");
}

if ($recipe_data['user_id'] !== $_SESSION['id']) {
    die("<script>alert('Access Denied: You do not own this recipe.'); window.location.href='myrecipes.php';</script>");
}

// 2. Fetch Ingredients and Steps into single strings (newline separated)

// A. Ingredients
$sql_ingredients = "SELECT ingredients FROM recipe WHERE recipe_id = ?";
$stmt_ingredients = mysqli_prepare($condb, $sql_ingredients);
$ingredients_text = "";
if ($stmt_ingredients) {
    mysqli_stmt_bind_param($stmt_ingredients, 'i', $recipe_id);
    mysqli_stmt_execute($stmt_ingredients);
    $result_ingredients = mysqli_stmt_get_result($stmt_ingredients);
    while($row = mysqli_fetch_assoc($result_ingredients)) {
        $ingredients_text .= htmlspecialchars($row['ingredients']) . "\n";
    }
    mysqli_stmt_close($stmt_ingredients);
}

// B. Steps
$sql_steps = "SELECT instructions FROM recipe WHERE recipe_id = ? ORDER BY instructions ASC";
$stmt_steps = mysqli_prepare($condb, $sql_steps);
$instructions_text = "";
if ($stmt_steps) {
    mysqli_stmt_bind_param($stmt_steps, 'i', $recipe_id);
    mysqli_stmt_execute($stmt_steps);
    $result_steps = mysqli_stmt_get_result($stmt_steps);
    while($row = mysqli_fetch_assoc($result_steps)) {
        $instructions_text .= htmlspecialchars($row['instructions']) . "\n";
    }
    mysqli_stmt_close($stmt_steps);
}

// C. Fetch all categories for dropdown
$categories = [];
$category_query = "SELECT DISTINCT category_name FROM recipe ORDER BY category_name";
$category_result = mysqli_query($condb, $category_query);
while ($row = mysqli_fetch_assoc($category_result)) {
    $categories[] = $row['category_name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Recipe - Stirrin.com</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; margin: 0; padding: 0; }
    </style>
</head>
<body>

<article>
    <div style="max-width: 1000px; margin: 20px auto; padding: 20px;">
        
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #1f1f1fff; margin-bottom: 10px;">Edit Recipe: <?php echo htmlspecialchars($recipe_data['title']); ?></h1>
            <p style="color: #666; font-size: 1.1em;">Modify your recipe details below</p>
        </div>

        <!-- Recipe Edit Form -->
        <div style="background: white; border: 2px solid #e1b47aff; border-radius: 10px; padding: 30px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="color: #1f1f1fff; margin-top: 0; margin-bottom: 25px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">Recipe Details</h3>
            
            <form action='edit_recipe_process.php' method='POST'>
                <!-- Hidden field to pass recipe ID -->
                <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">

                <!-- Recipe Title -->
                <div style="margin-bottom: 25px;">
                    <label for="title" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Recipe Title</label>
                    <input type="text" name="title" required 
                           style="width: 100%; max-width: 400px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em;"
                           value="<?php echo htmlspecialchars($recipe_data['title']); ?>">
                </div>

                <!-- Description -->
                <div style="margin-bottom: 25px;">
                    <label for="description" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Short Description</label>
                    <textarea name="description" rows="4" required 
                              style="width: 100%; max-width: 500px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; resize: vertical;"><?php echo htmlspecialchars($recipe_data['description']); ?></textarea>
                </div>

                <!-- Ingredients -->
                <div style="margin-bottom: 25px;">
                    <label for="ingredients" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">
                        Ingredients (List each ingredient on a new line)
                    </label>
                    <textarea name="ingredients" rows="10" required 
                              style="width: 100%; max-width: 700px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; resize: vertical; font-family: monospace;"><?php echo trim($ingredients_text); ?></textarea>
                    <small style="color: #666; margin-top: 5px; display: block;">
                        Tip: Enter each ingredient on a separate line for better formatting.
                    </small>
                </div>

                <!-- Instructions -->
                <div style="margin-bottom: 30px;">
                    <label for="instructions" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">
                        Instructions
                    </label>
                    <textarea name="instructions" rows="12" required 
                              style="width: 100%; max-width: 700px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; resize: vertical; font-family: monospace;"><?php echo trim($instructions_text); ?></textarea>
                    <small style="color: #666; margin-top: 5px; display: block;">
                        Tip: Number each step for clarity (Step 1:, Step 2:, etc.)
                    </small>
                </div>

                <!-- Category -->
                <div style="margin-bottom: 25px;">
                    <label for="category" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Category</label>
                    <select name="category" required 
                            style="width: 100%; max-width: 300px; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; background: white;">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                <?php echo ($cat === $recipe_data['category_name']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Image Note -->
                <div style="background: #fff0e7ff; border: 1px solid #e1b47aff; border-radius: 8px; padding: 15px; margin-bottom: 25px;">
                    <h4 style="color: #1f1f1fff; margin-top: 0; margin-bottom: 10px;">📝 Image Note</h4>
                    <p style="color: #666; margin: 0; line-height: 1.6;">
                        Recipe images cannot be changed from this form. Please use the separate image management tool to update your recipe image.
                    </p>
                </div>

                <!-- Submit Button -->
                <div style="text-align: center;">
                    <button type="submit" 
                            style="background-color: #e1b47aff; color: black; padding: 15px 40px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1.1em; transition: background-color 0.3s;"
                            onmouseover="this.style.backgroundColor='#9b8e7cff'" 
                            onmouseout="this.style.backgroundColor='#e1b47aff'">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Additional Info Section -->
        <div style="background: #fff0e7ff; border: 1px solid #e1b47aff; border-radius: 8px; padding: 20px; margin-top: 20px;">
            <h4 style="color: #1f1f1fff; margin-top: 0; margin-bottom: 15px;">📝 Editing Guidelines</h4>
            <ul style="color: #666; margin: 0; padding-left: 20px; line-height: 1.6;">
                <li>Ensure your recipe title is clear and descriptive</li>
                <li>Provide accurate measurements and cooking times</li>
                <li>Ingredients and instructions should be easy to follow</li>
                <li>Use proper formatting with each ingredient/step on a new line</li>
                <li>All changes will be saved immediately upon submission</li>
            </ul>
        </div>
    </div>
</article>

<?php include('footer.php'); ?>
</body>
</html>
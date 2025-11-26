<?php
session_start();
include('header.php');
include('connection.php');

function fetch_featured_recipes($condb) {
    $sql = "SELECT 
                r.recipe_id, 
                r.title, 
                r.description, 
                COALESCE(i.image_path, 'img/placeholder.png') AS image_path
            FROM 
                recipe r
            LEFT JOIN 
                recipe_images i ON r.recipe_id = i.recipe_id AND i.type = 'main'
            WHERE 
                r.status = 'verified'
            ORDER BY 
                r.date_submitted DESC
            LIMIT 4";
            
    $result = mysqli_query($condb, $sql);
    
    if (!$result) {
        error_log("Database error fetching featured recipes: " . mysqli_error($condb));
        return [];
    }
    
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

$query_recipes = "
    SELECT 
        r.recipe_id, 
        r.title, 
        r.description,
        r.date_submitted,
        u.user_name,
        ri.image_path
    FROM 
        recipe r
    JOIN 
        user u ON r.user_id = u.user_id
    LEFT JOIN
        recipe_images ri ON r.recipe_id = ri.recipe_id
    WHERE 
        r.status = 'verified'
    ORDER BY 
        r.date_submitted DESC 
    LIMIT 5
";

$result_recipes = mysqli_query($condb, $query_recipes);

?>

<article>
    <!-- Welcome & Call to Action (Hero Section) -->
    <div style="background-color: #ffe6caff; padding: 50px; border-radius: 10px; margin-bottom: 40px; text-align: center;">
        <h1 style="color: #000000ff; font-size: 2.5em; margin-bottom: 10px;">Welcome to Stirrin'</h1>
        <p style="font-size: 1.2em; color: #232323ff;">Your community hub for sharing and discovering delicious, home-cooked recipes from around the world.</p>
        <div style="margin-top: 25px;">
            <?php if (empty($_SESSION['user_lvl']) || $_SESSION['user_lvl'] == 'user'): ?>
            <a href="browse.php" style="background-color: #e1b47aff; color: black; padding: 12px 25px; text-decoration: none; border-radius: 5px; margin-right: 15px; font-weight: bold; display: inline-block;">Browse Recipes</a>
            <a href="submit.php" style="background-color: #1f1f1fff; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">Submit Yours!</a>
            <?php endif; ?>
        </div>
    </div>
<hr>
    <!-- Featured Recipes Section -->
    <h2>🔥 Today's Top Recipes</h2>
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
    <?php
    if (mysqli_num_rows($result_recipes) > 0) {
        while ($recipe = mysqli_fetch_assoc($result_recipes)) {
            $short_description = substr(htmlspecialchars($recipe['description']), 0, 100) . (strlen($recipe['description']) > 100 ? '...' : '');
            $image_path = htmlspecialchars($recipe['image_path'] ?? 'img/placeholder.png'); // Use placeholder if no image
            
            echo "
            <div style='background-color: white; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); width: 100%; max-width: 350px; text-align: left; overflow: hidden;'>
                <!-- Image Section -->
                <div style='height: 200px; overflow: hidden;'>
                    <img src='{$image_path}' alt='Image of {$recipe['title']}' 
                         style='width: 100%; height: 100%; object-fit: cover; border-bottom: 1px solid #e1b47aff;'>
                </div>
                
                <!-- Content Section -->
                <div style='padding: 15px;'>
                    <h3 style='color: #1f1f1fff; margin-top: 0; margin-bottom: 10px; font-size: 1.2em;'>
                        <a href='view_recipe.php?id={$recipe['recipe_id']}' style='color: #000000ff; text-decoration: none;'>
                            " . htmlspecialchars($recipe['title']) . "
                        </a>
                    </h3>
                    <p style='font-size: 0.9em; color: #555; margin-bottom: 10px;'>
                        By: " . htmlspecialchars($recipe['user_name']) . "
                    </p>
                    <p style='font-size: 0.9em; color: #333; height: 40px; overflow: hidden;'>
                        {$short_description}
                    </p>
                    <a href='view_recipe.php?id={$recipe['recipe_id']}' 
                       style='display: inline-block; padding: 8px 15px; background-color: #e1b47aff; color: black; text-decoration: none; border-radius: 5px; margin-top: 10px; font-weight: bold;'>
                        View Recipe
                    </a>
                </div>
            </div>";
        }
    } else {
        echo "<p>No verified recipes have been posted yet. Be the first!</p>";
    }
    ?>
    </div>
</article>
<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>

<?php
session_start();
include('header.php');
include('connection.php');

// Define the search term
$search_term = $_POST['search'] ?? '';
$search_query = "%{$search_term}%";

// Fetch all Verified Recipes (Filtered by Search if applicable)
$query_recipes = "
    SELECT 
        r.recipe_id, 
        r.title, 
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
        r.status = 'verified' AND r.title LIKE ?
    ORDER BY 
        r.date_submitted DESC
";

$stmt = mysqli_prepare($condb, $query_recipes);
mysqli_stmt_bind_param($stmt, 's', $search_query);
mysqli_stmt_execute($stmt);
$result_recipes = mysqli_stmt_get_result($stmt);

?>

<article>
    <h2>Browse All Verified Recipes</h2>
    
    <!-- Search Form -->
    <div style="margin-bottom: 30px; text-align: center;">
        <form action="browse.php" method="POST" style="display: inline-block;">
            <input type="text" name="search" placeholder="Search by recipe title..." value="<?= htmlspecialchars($search_term) ?>" 
                   style="padding: 10px; border: 1px solid #ccc; border-radius: 5px; width: 300px; margin-right: 10px; font-size: 1em;">
            <input type="submit" value="Search" style="padding: 10px 20px; border: none; border-radius: 5px; background-color: #e1b47aff; color: black; cursor: pointer; font-weight: bold; font-size: 1em;">
        </form>
    </div>

    <?php
    if (mysqli_num_rows($result_recipes) > 0) {
        // Updated table styling: using collapse for thin lines and consistent border-bottom on rows
        echo "<table style='width: 90%; max-width: 900px; margin: 0 auto; border-collapse: collapse; text-align: center; background-color: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;'>";
        
        // Table Header
        echo "<thead style='background-color: #1f1f1fff; color: white;'>";
        echo "<tr>
                <th style='padding: 15px;'>Image</th>
                <th style='padding: 15px;'>Title</th>
                <th style='padding: 15px;'>Submitted By</th>
                <th style='padding: 15px;'>Date</th>
                <th style='padding: 15px;'>Action</th>
              </tr>";
        echo "</thead>";
        
        // Table Body
        echo "<tbody>";
        while ($row = mysqli_fetch_assoc($result_recipes)) {
            $recipe_id = $row['recipe_id'];
            $image_path = htmlspecialchars($row['image_path'] ?? 'img/placeholder.png');

            // Row styling: subtle bottom border for thin line separation
            echo "<tr style='border-bottom: 1px solid #eee;'>";
            
            // Image Column
            echo "<td style='padding: 10px;'>
                    <img src='{$image_path}' alt='{$row['title']}' 
                         style='width: 80px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;'>
                  </td>";
            
            echo "<td style='padding: 10px; font-weight: bold;'>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td style='padding: 10px;'>" . htmlspecialchars($row['user_name']) . "</td>";
            echo "<td style='padding: 10px; color: #555;'>" . date('M d, Y', strtotime($row['date_submitted'])) . "</td>";
            
            // Action Column
            echo "<td style='padding: 10px;'>
                    <a href='view_recipe.php?id=" . $recipe_id . "' 
                       style='padding: 6px 12px; background-color: #e1b47aff; color: black; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold;'>
                       View
                    </a>
                  </td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p style='text-align: center; margin-top: 30px;'>No verified recipes found matching '<strong>" . htmlspecialchars($search_term) . "</strong>'.</p>";
    }
    ?>
</article>

<?php
include('footer.php');
?>
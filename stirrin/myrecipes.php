<?php
include('guard_user.php');
include('header.php');
include('connection.php');
$user_id = $_SESSION['id'];
$query_recipes = "
    SELECT 
        r.recipe_id, 
        r.title, 
        r.date_submitted,
        r.status,
        ri.image_path
    FROM 
        recipe r
    LEFT JOIN
        recipe_images ri ON r.recipe_id = ri.recipe_id
    WHERE 
        r.user_id = ?
    ORDER BY 
        r.date_submitted DESC
";
$stmt = mysqli_prepare($condb, $query_recipes);
mysqli_stmt_bind_param($stmt, 's', $user_id);
mysqli_stmt_execute($stmt);
$result_recipes = mysqli_stmt_get_result($stmt);
?>
<article>
    <h2>My Submitted Recipes</h2>
    <p>View the status of the recipes you have submitted.</p>
    <?php
    if (mysqli_num_rows($result_recipes) > 0) {
        echo "<table style='width: 90%; max-width: 900px; margin: 0 auto; border-collapse: collapse; text-align: center; background-color: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;'>";  
        echo "<thead style='background-color: #1f1f1fff; color: white;'>";
        echo "<tr>
                <th style='padding: 15px;'>Image</th>
                <th style='padding: 15px;'>Title</th>
                <th style='padding: 15px;'>Status</th>
                <th style='padding: 15px;'>Date Submitted</th>
                <th style='padding: 15px;'>Action</th>
              </tr>";
        echo "</thead>";
        echo "<tbody>";
        while ($row = mysqli_fetch_assoc($result_recipes)) {
            $recipe_id = $row['recipe_id'];
            $image_path = htmlspecialchars($row['image_path'] ?? 'img/placeholder.png');
            $status = htmlspecialchars(ucfirst($row['status']));
            $status_color = '#aaa'; 
            if ($row['status'] === 'verified') {
                $status_color = '#3cb371';
            } elseif ($row['status'] === 'rejected') {
                $status_color = '#b22222';
            }
            echo "<tr style='border-bottom: 1px solid #eee;'>";
            echo "<td style='padding: 10px;'>
                    <img src='{$image_path}' alt='{$row['title']}' 
                         style='width: 80px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;'>
                  </td>";
            
            echo "<td style='padding: 10px; font-weight: bold;'>" . htmlspecialchars($row['title']) . "</td>";
            echo "<td style='padding: 10px;'>
                    <span style='color: {$status_color}; font-weight: bold;'>{$status}</span>
                  </td>";
            
            echo "<td style='padding: 10px; color: #555;'>" . date('M d, Y', strtotime($row['date_submitted'])) . "</td>";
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
        echo "<p style='text-align: center; margin-top: 30px;'>You have not submitted any recipes yet.</p>";
    }
    ?>
</article>
<?php include('footer.php'); ?>
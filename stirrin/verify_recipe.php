<?php
include('guard_admin.php');
include('header.php');
include('connection.php');
$query_pending = "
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
        r.status='pending' 
    ORDER BY 
        r.date_submitted ASC
";
$result_pending = mysqli_query($condb, $query_pending);
?>
<article>
    <div style="max-width: 1200px; margin: 20px auto; padding: 20px;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #1f1f1fff; margin-bottom: 10px;">Admin Review: Pending Recipes</h1>
            <p style="color: #666; font-size: 1.1em;">Recipes submitted by users awaiting your verification.</p>
        </div>
        <?php
        if (mysqli_num_rows($result_pending) > 0) {
            echo "<table style='width: 100%; border-collapse: collapse; text-align: left; background-color: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;'>";
            echo "<thead style='background-color: #1f1f1fff; color: white;'>";
            echo "<tr>
                    <th style='padding: 15px;'>Image</th>
                    <th style='padding: 15px;'>Recipe Title</th>
                    <th style='padding: 15px;'>Description Preview</th>
                    <th style='padding: 15px;'>Submitted By</th>
                    <th style='padding: 15px;'>Date</th>
                    <th style='padding: 15px; text-align: center;'>Action</th>
                  </tr>";
            echo "</thead>";
            echo "<tbody>";
            while ($row = mysqli_fetch_assoc($result_pending)) {
                $recipe_id = $row['recipe_id'];
                $image_path = htmlspecialchars($row['image_path'] ?? 'img/placeholder.png');
                $description_preview = strlen($row['description']) > 100 ? 
                    substr($row['description'], 0, 100) . '...' : 
                    $row['description'];
                echo "<tr style='border-bottom: 1px solid #eee;'>";
                echo "<td style='padding: 15px; vertical-align: top;'>
                        <img src='{$image_path}' alt='{$row['title']}' 
                             style='width: 80px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;'>
                      </td>";
                echo "<td style='padding: 15px; font-weight: bold; vertical-align: top;'>" . 
                     htmlspecialchars($row['title']) . "</td>";
                echo "<td style='padding: 15px; color: #555; vertical-align: top;'>" . 
                     htmlspecialchars($description_preview) . "</td>";
                echo "<td style='padding: 15px; vertical-align: top;'>" . 
                     htmlspecialchars($row['user_name']) . "</td>";
                echo "<td style='padding: 15px; color: #555; vertical-align: top;'>" . 
                     date('M d, Y', strtotime($row['date_submitted'])) . "</td>";
                echo "<td style='padding: 15px; text-align: center; vertical-align: top;'>
                        <a href='view_recipe.php?id=" . $recipe_id . "' 
                           style='padding: 8px 12px; background-color: #1f1f1fff; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold; margin: 2px; display: inline-block;'>
                           View
                        </a><br>
                        <a href='verify_process.php?id=" . $recipe_id . "&action=approve' 
                           style='padding: 8px 12px; background-color: #3cb371; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold; margin: 2px; display: inline-block;'>
                           Approve
                        </a><br>
                        <a href='verify_process.php?id=" . $recipe_id . "&action=reject' 
                           style='padding: 8px 12px; background-color: #b22222; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold; margin: 2px; display: inline-block;'>
                           Reject
                        </a>
                      </td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<div style='text-align: center; padding: 40px; background: white; border: 2px dashed #e1b47aff; border-radius: 10px;'>
                    <h3 style='color: #666; margin-bottom: 10px;'>No Pending Recipes</h3>
                    <p style='color: #999; margin: 0;'>No recipes currently require review.</p>
                  </div>";
        }
        ?>
    </div>
</article>
<?php include('footer.php'); ?>
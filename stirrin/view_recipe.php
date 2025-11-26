<?php
session_start();
include('header.php');
include('connection.php');
if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<script>alert('Invalid recipe ID.'); window.location.href='index.php';</script>");
}
$recipe_id = (int)$_GET['id'];
$is_user_logged_in = isset($_SESSION['user_lvl']) && ($_SESSION['user_lvl'] == 'user' || $_SESSION['user_lvl'] == 'admin');
$is_admin = isset($_SESSION['user_lvl']) && $_SESSION['user_lvl'] == 'admin';
$logged_in_id = null;
if ($is_user_logged_in && isset($_SESSION['id'])) {
    $logged_in_id = $_SESSION['id'];
    $check_user = "SELECT user_id FROM user WHERE user_id = ?";
    $stmt_check = mysqli_prepare($condb, $check_user);
    mysqli_stmt_bind_param($stmt_check, 's', $logged_in_id); // 's' for string
    mysqli_stmt_execute($stmt_check);
    $user_result = mysqli_stmt_get_result($stmt_check);
    $user_exists = mysqli_fetch_assoc($user_result);
    mysqli_stmt_close($stmt_check);
    if (!$user_exists) {
        $is_user_logged_in = false;
        $logged_in_id = null;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_user_logged_in && $logged_in_id) {
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comment_text = isset($_POST['comment_text']) ? mysqli_real_escape_string($condb, $_POST['comment_text']) : '';
    $recipe_id_post = (int)$_POST['recipe_id'];
    if ($rating < 1 || $rating > 5) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var message = 'Please select a rating between 1 and 5 stars.';
                var messageBox = document.createElement('div');
                messageBox.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);padding:20px;background:white;border:2px solid #e1b47aff;z-index:1000;box-shadow:0 0 10px rgba(0,0,0,0.5);';
                messageBox.innerHTML = '<p>' + message + '</p><button onclick=\"this.parentNode.remove()\" style=\"padding: 10px; background-color: #e1b47aff; color: black; border: none; cursor: pointer;\">OK</button>';
                document.body.appendChild(messageBox);
            });
        </script>";
    } else {
        $check_existing = "SELECT comment_id FROM comments WHERE recipe_id = ? AND user_id = ?";
        $stmt_check = mysqli_prepare($condb, $check_existing);
        mysqli_stmt_bind_param($stmt_check, 'is', $recipe_id_post, $logged_in_id);
        mysqli_stmt_execute($stmt_check);
        $existing_result = mysqli_stmt_get_result($stmt_check);
        $existing_comment = mysqli_fetch_assoc($existing_result);
        mysqli_stmt_close($stmt_check);
        
        if ($existing_comment) {
            $query_update = "
                UPDATE comments 
                SET rating = ?, comment_text = ?, comment_date = NOW()
                WHERE recipe_id = ? AND user_id = ?
            ";
            $stmt_update = mysqli_prepare($condb, $query_update);
            mysqli_stmt_bind_param($stmt_update, 'isis', $rating, $comment_text, $recipe_id_post, $logged_in_id);
            
            if (mysqli_stmt_execute($stmt_update)) {
                echo "<script>alert('Your review has been updated.'); window.location.href='view_recipe.php?id=$recipe_id_post';</script>";
                exit;
            } else {
                $error_msg = mysqli_error($condb);
                echo "<script>alert('Failed to update review. Error: $error_msg');</script>";
            }
        } else {
            $query_insert = "
                INSERT INTO comments 
                    (recipe_id, user_id, rating, comment_text, comment_date) 
                VALUES 
                    (?, ?, ?, ?, NOW())
            ";

            $stmt_insert = mysqli_prepare($condb, $query_insert);
            mysqli_stmt_bind_param($stmt_insert, 'isis', $recipe_id_post, $logged_in_id, $rating, $comment_text); // 'is' for integer, string
            
            if (mysqli_stmt_execute($stmt_insert)) {
                echo "<script>alert('Your review has been submitted.'); window.location.href='view_recipe.php?id=$recipe_id_post';</script>";
                exit;
            } else {
                $error_msg = mysqli_error($condb);
                echo "<script>alert('Failed to submit review. Error: $error_msg');</script>";
            }
        }
    }
}
$query_recipe = "
    SELECT 
        r.title, 
        r.description, 
        r.ingredients, 
        r.instructions, 
        r.user_id,
        r.date_submitted,
        r.status,
        u.user_name,
        ri.image_path
    FROM 
        recipe r
    JOIN 
        user u ON r.user_id = u.user_id
    LEFT JOIN
        recipe_images ri ON r.recipe_id = ri.recipe_id
    WHERE 
        r.recipe_id = ?
";
$stmt = mysqli_prepare($condb, $query_recipe);
if (!$stmt) {
    die("Database error while preparing statement: " . mysqli_error($condb));
}
mysqli_stmt_bind_param($stmt, 'i', $recipe_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$recipe = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
if (!$recipe) {
    die("<script>alert('Recipe not found.'); window.location.href='index.php';</script>");
}
$ingredients_list = explode("\n", htmlspecialchars($recipe['ingredients']));
$instructions_list = explode("\n", htmlspecialchars($recipe['instructions']));

$query_avg_rating = "
    SELECT 
        AVG(rating) AS avg_rating,
        COUNT(rating) AS total_reviews
    FROM 
        comments 
    WHERE 
        recipe_id = ?
";
$stmt_rating = mysqli_prepare($condb, $query_avg_rating);
mysqli_stmt_bind_param($stmt_rating, 'i', $recipe_id);
mysqli_stmt_execute($stmt_rating);
$rating_result = mysqli_stmt_get_result($stmt_rating);
$rating_data = mysqli_fetch_assoc($rating_result);
mysqli_stmt_close($stmt_rating);
$avg_rating = $rating_data['avg_rating'];
$total_reviews = $rating_data['total_reviews'];
$status_text = ucfirst($recipe['status']);
$status_color = 'orange'; // Default/Pending
if ($recipe['status'] === 'verified') {
    $status_color = '#3cb371'; // Green for Verified
} elseif ($recipe['status'] === 'rejected') {
    $status_color = '#b22222'; // Red for Rejected
}
$can_edit = false;
$logged_in_user_id = $_SESSION['id'] ?? null;
$logged_in_user_lvl = $_SESSION['user_lvl'] ?? null;
$recipe_owner_id = $recipe['user_id'];
if ($logged_in_user_lvl == 'admin' || 
    ($logged_in_user_lvl == 'user' && $logged_in_user_id == $recipe_owner_id)) {
    $can_edit = true;
}
?>
<!-- Use the standard 'article' container defined in header.php -->
<article>
    <h2 style="color: #1f1f1fff;"><?= htmlspecialchars($recipe['title']) ?></h2>
    <!-- Main Recipe Details Card -->
    <div style="max-width: 800px; margin: 20px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; border-radius: 8px; text-align: left;">
        <!-- EDIT BUTTON DISPLAY AREA -->
        <?php if ($can_edit): ?>
            <div style="text-align: right; margin-bottom: 15px;">
                <a href="edit_recipe.php?id=<?= $recipe_id ?>" 
                   style="background-color: #e1b47aff; color: black; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block;">
                    Edit Recipe
                </a>
            </div>
        <?php endif; ?>
        <!-- END EDIT BUTTON -->
        <!-- FLEX CONTAINER FOR IMAGE AND PRIMARY DETAILS -->
        <div style="display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">
            <!-- 1. Image Container (Flexible) -->
            <div style="flex: 1 1 300px; text-align: center;">
                <?php if (!empty($recipe['image_path'])): ?>
                    <img src="<?= htmlspecialchars($recipe['image_path']) ?>" 
                         alt="<?= htmlspecialchars($recipe['title']) ?>" 
                         style="max-width: 100%; height: auto; border-radius: 8px; border: 1px solid #e1b47aff; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <div style="height: 200px; background-color: #f8f8f8; border: 1px dashed #e1b47aff; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #aaa;">
                        (No image available)
                    </div>
                <?php endif; ?>
            </div>
            <!-- 2. Metadata, Status, & Description Container (Flexible) -->
            <div style="flex: 2 1 400px; min-width: 300px;">
                <p style="font-size: 0.9em; color: #555; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0;">
                    Submitted by: <strong><?= htmlspecialchars($recipe['user_name']) ?></strong><br>
                    on <?= date('M d, Y', strtotime($recipe['date_submitted'])) ?>
                </p>
                <!-- NEW: Status Badge -->
                <div style="margin-bottom: 20px; padding: 8px 15px; background-color: #f0f0f0; border-left: 5px solid <?= $status_color ?>; border-radius: 4px;">
                    <strong style="color: #333; font-size: 0.9em;">STATUS: </strong>
                    <span style="color: <?= $status_color ?>; font-weight: bold; font-size: 1.1em;"><?= $status_text ?></span>
                </div>
                <!-- END STATUS -->
                <h3 style="color: #e1b47aff; margin-top: 0;">Description</h3>
                <p style="line-height: 1.6; color: #333;"><?= nl2br(htmlspecialchars($recipe['description'])) ?></p>
            </div>
        </div>
        <!-- END FLEX CONTAINER -->
        <hr style="border: 0; height: 1px; background-color: #e1b47aff; margin: 25px 0;">
        <div style="margin-bottom: 30px; padding: 15px; background-color: #fff0e7ff; border-left: 5px solid #e1b47aff; border-radius: 4px; text-align: center;">
        <?php if ($total_reviews > 0): 
            $stars = str_repeat('&#9733;', floor($avg_rating)) . str_repeat('&#9734;', 5 - floor($avg_rating));
        ?>
            <h3 style="color: #e1b47aff; margin: 0 0 5px 0;">Overall Rating</h3>
            <div style="font-size: 2em; color: gold; text-shadow: 1px 1px 2px #0000004d;">
                <?= $stars ?>
            </div>
            <p style="margin: 5px 0 0 0; color: #333;">
                <strong><?= number_format($avg_rating, 1) ?></strong> out of 5 stars (<?= $total_reviews ?> reviews)
            </p>
        <?php else: ?>
            <p style="margin: 0; color: #555;">Be the first to rate this recipe!</p>
        <?php endif; ?>
    </div>
        <!-- Ingredients List (Full Width) -->
        <h3 style="color: #e1b47aff; margin-top: 30px;">Ingredients</h3>
        <ul style="list-style-type: disc; padding-left: 20px; line-height: 1.7; color: #333;">
        <?php 
        foreach ($ingredients_list as $step): 
        ?>
            <?php if (trim($step) !== ''): ?>
                <li style="margin-bottom: 5px;"><?= htmlspecialchars(trim($step)) ?></li>
            <?php endif; ?>
        <?php endforeach; ?>
        </ul>
        <!-- Instructions List (Full Width) -->
        <h3 style="color: #e1b47aff; margin-top: 30px;">Instructions</h3>
        <ol style="padding-left: 20px; line-height: 1.7; color: #333;">
        <?php 
        foreach ($instructions_list as $step): 
        ?>
            <?php if (trim($step) !== ''): ?>
                <li style="margin-bottom: 5px;"><?= htmlspecialchars(trim($step)) ?></li>
            <?php endif; ?>
        <?php endforeach; ?>
        </ol>
        <hr style="border: 0; height: 1px; background-color: #e1b47aff; margin: 25px 0;">
        <section id="comments-section" style="text-align: left;">
        <h3 style="color: #1f1f1fff; border-bottom: 2px solid #e1b47aff; padding-bottom: 10px;">User Reviews & Comments</h3>
        <?php if ($is_user_logged_in && $logged_in_id): ?>
            <!-- Submission Form -->
            <div style="border: 1px solid #ddd; padding: 20px; margin-bottom: 30px; background-color: #f9f9f9; border-radius: 6px;">
                <h4 style="color: #13100bff; margin-top: 0;">Submit Your Rating & Comment</h4>
                <form method="POST" action="view_recipe.php?id=<?= $recipe_id ?>">
                    <input type="hidden" name="recipe_id" value="<?= $recipe_id ?>">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label for="rating" style="display: block; font-weight: bold; margin-bottom: 5px;">Your Rating (1-5 Stars):</label>
                        <select id="rating" name="rating" required style="padding: 10px; width: 100%; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="">Select a rating</option>
                            <option value="5">5 Stars - Excellent</option>
                            <option value="4">4 Stars - Very Good</option>
                            <option value="3">3 Stars - Good</option>
                            <option value="2">2 Stars - Fair</option>
                            <option value="1">1 Star - Poor</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label for="comment_text" style="display: block; font-weight: bold; margin-bottom: 5px;">Your Comment (Optional):</label>
                        <textarea id="comment_text" name="comment_text" rows="4" style="padding: 10px; width: 98%; border: 1px solid #ccc; border-radius: 4px; resize: vertical;"></textarea>
                    </div>

                    <input type="submit" value="Submit Review" style="background-color: #e1b47aff; color: black; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                </form>
            </div>
        <?php else: ?>
            <p style="text-align: center; margin-bottom: 30px;">
                <a href="user_login.php" style="color: #000000ff; font-weight: bold;">Login</a> to submit your own rating and comment!
                <?php if ($is_user_logged_in && !$logged_in_id): ?>
                    <br><small style="color: red;">(Note: Your user account was not found in the database. Please contact administrator.)</small>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <!-- Display Existing Comments -->
        <hr style="border: 0; height: 1px; background-color: #e1b47aff; margin: 25px 0;">
        <h4 style="color: #1f1f1fff;">All Comments</h4>
        <?php
        $query_comments = "
            SELECT 
                c.*, 
                u.user_name 
            FROM 
                comments c 
            LEFT JOIN 
                user u ON c.user_id = u.user_id 
            WHERE 
                c.recipe_id = ? 
            ORDER BY 
                c.comment_date DESC
                ";
        $stmt_comments = mysqli_prepare($condb, $query_comments);
        mysqli_stmt_bind_param($stmt_comments, 'i', $recipe_id);
        mysqli_stmt_execute($stmt_comments);
        $comments_result = mysqli_stmt_get_result($stmt_comments);
        if (mysqli_num_rows($comments_result) > 0) {
            while ($comments = mysqli_fetch_assoc($comments_result)):
                $user_rating = $comments['rating'] ?? 0;
                $stars_display = ($user_rating > 0) ? str_repeat('&#9733;', $user_rating) . str_repeat('&#9734;', 5 - $user_rating) : 'No Rating Provided';
                $rating_style = ($user_rating > 0) ? 'color: gold; font-size: 1.1em;' : 'color: #999; font-style: italic;';
                $reviewer_name = htmlspecialchars($comments['user_name']);   
        ?>
                <div style="border: 1px solid #eee; padding: 15px; margin-bottom: 15px; border-radius: 6px; background-color: #fefefeff;">
                    <p style="margin: 0 0 5px 0;">
                        <strong><?= htmlspecialchars($comments['user_name']) ?></strong> 
                        <span style="font-size: 0.8em; color: #999;">on <?= date('M d, Y', strtotime($comments['comment_date'])) ?></span>
                    </p>
                    <div style="margin-bottom: 10px; <?= $rating_style ?>"><?= $stars_display ?></div>
                    <p style="margin: 0; line-height: 1.5;"><?= nl2br(htmlspecialchars($comments['comment_text'])) ?></p>
                </div>
        <?php
            endwhile;
        } else {
            echo "<p style='color: #666; text-align: center;'>No comments yet. Be the first!</p>";
        }
        mysqli_stmt_close($stmt_comments);
        ?>
    </section>
    </div>
</article>
<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>
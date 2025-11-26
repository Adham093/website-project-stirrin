<?php
session_start();
include('header.php');
include('connection.php');
$is_user_logged_in = isset($_SESSION['user_lvl']) && ($_SESSION['user_lvl'] == 'user' || $_SESSION['user_lvl'] == 'admin');
$logged_in_id = $is_user_logged_in ? $_SESSION['id'] : null;
if (!$is_user_logged_in) {
    header("Location: user_login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_user_logged_in && $logged_in_id) {
    $post_title = mysqli_real_escape_string($condb, $_POST['post_title']);
    $post_content = mysqli_real_escape_string($condb, $_POST['post_content']);
    
    if (!empty($post_title) && !empty($post_content)) {
        $query = "INSERT INTO community_posts (user_id, post_title, post_content, created_at, status) VALUES (?, ?, ?, NOW(), 'pending')";
        $stmt = mysqli_prepare($condb, $query);
        mysqli_stmt_bind_param($stmt, 'sss', $logged_in_id, $post_title, $post_content);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Your post has been submitted successfully! It is now pending administrator review.'); window.location.href='community.php';</script>";
            exit();
        } else {
            echo "<script>alert('Failed to submit post. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Please fill in both title and content.');</script>";
    }
}
?>

<article>
    <div style="max-width: 1000px; margin: 20px auto; padding: 20px;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #1f1f1fff; margin-bottom: 10px;">Create New Discussion</h1>
            <p style="color: #666; font-size: 1.1em;">Start a new conversation with the community!</p>
        </div>
        <!-- New Post Form -->
        <div style="background: white; border: 2px solid #e1b47aff; border-radius: 10px; padding: 30px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="color: #1f1f1fff; margin-top: 0; margin-bottom: 25px;">Post Details</h3>
            <form method="POST" action="submit_comm.php">
                <!-- Post Title -->
                <div style="margin-bottom: 25px;">
                    <label for="post_title" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Post Title</label>
                    <input type="text" name="post_title" required 
                           style="width: 100%; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em;"
                           placeholder="What's your cooking question or topic?">
                </div>
                <!-- Post Content -->
                <div style="margin-bottom: 30px;">
                    <label for="post_content" style="display: block; font-weight: bold; margin-bottom: 8px; color: #333;">Post Content</label>
                    <textarea name="post_content" required rows="8" 
                              style="width: 100%; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em; resize: vertical;"
                              placeholder="Share your thoughts, questions, or cooking experiences..."></textarea>
                </div>
                <!-- Submit Button -->
                <div style="text-align: center;">
                    <button type="submit" 
                            style="background-color: #e1b47aff; color: black; padding: 15px 40px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1.1em; transition: background-color 0.3s; margin-right: 15px;"
                            onmouseover="this.style.backgroundColor='#9b8e7cff'" 
                            onmouseout="this.style.backgroundColor='#e1b47aff'">
                        Submit Post
                    </button>
                    <a href="community.php" 
                       style="background-color: #f0f0f0; color: #333; padding: 15px 30px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 1.1em; text-decoration: none; display: inline-block; transition: background-color 0.3s;"
                       onmouseover="this.style.backgroundColor='#e0e0e0'" 
                       onmouseout="this.style.backgroundColor='#f0f0f0'">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
        <!-- Guidelines Section -->
        <div style="background: #fff0e7ff; border: 1px solid #e1b47aff; border-radius: 8px; padding: 20px;">
            <h4 style="color: #1f1f1fff; margin-top: 0; margin-bottom: 15px;">💡 Posting Guidelines</h4>
            <ul style="color: #666; margin: 0; padding-left: 20px; line-height: 1.6;">
                <li>Be specific and clear in your post title</li>
                <li>Provide enough context for others to understand your question</li>
                <li>Share your own experiences and insights</li>
                <li>Be respectful and constructive in your discussions</li>
                <li>Use appropriate language and avoid spam</li>
                <li><strong>All posts will be reviewed by administrators before being published</strong></li>
            </ul>
        </div>
    </div>
</article>
<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>
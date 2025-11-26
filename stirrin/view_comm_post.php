<?php
session_start();
include('header.php');
include('connection.php');
$is_user_logged_in = isset($_SESSION['user_lvl']) && ($_SESSION['user_lvl'] == 'user' || $_SESSION['user_lvl'] == 'admin');
$is_admin = isset($_SESSION['user_lvl']) && $_SESSION['user_lvl'] == 'admin';
$logged_in_id = $is_user_logged_in ? $_SESSION['id'] : null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_user_logged_in && isset($_POST['submit_comment'])) {
    $post_id = (int)$_POST['post_id'];
    $comment_content = mysqli_real_escape_string($condb, $_POST['comment_content']);
    
    if (!empty($comment_content)) {
        $query = "INSERT INTO community_comments (post_id, user_id, comment_content, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = mysqli_prepare($condb, $query);
        mysqli_stmt_bind_param($stmt, 'iss', $post_id, $logged_in_id, $comment_content);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Your comment has been submitted!'); window.location.href='view_comm_post.php?id=$post_id';</script>";
        } else {
            echo "<script>alert('Failed to submit comment. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Please write a comment.');</script>";
    }
}
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid post ID");
}
$post_id = (int)$_GET['id'];
if ($is_admin) {
    $query_post = "
        SELECT 
            cp.*,
            u.user_name,
            u.user_id
        FROM 
            community_posts cp
        JOIN 
            user u ON cp.user_id = u.user_id
        WHERE 
            cp.post_id = ?
    ";
} else {
    $query_post = "
        SELECT 
            cp.*,
            u.user_name,
            u.user_id
        FROM 
            community_posts cp
        JOIN 
            user u ON cp.user_id = u.user_id
        WHERE 
            cp.post_id = ? AND cp.status = 'verified'
    ";
}
$stmt = mysqli_prepare($condb, $query_post);
mysqli_stmt_bind_param($stmt, 'i', $post_id);
mysqli_stmt_execute($stmt);
$post_result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($post_result);
if (!$post) {
    die("Post not found");
}
$query_comments = "
    SELECT 
        cc.*,
        u.user_name
    FROM 
        community_comments cc
    JOIN 
        user u ON cc.user_id = u.user_id
    WHERE 
        cc.post_id = ?
    ORDER BY 
        cc.created_at ASC
";
$stmt_comments = mysqli_prepare($condb, $query_comments);
mysqli_stmt_bind_param($stmt_comments, 'i', $post_id);
mysqli_stmt_execute($stmt_comments);
$comments_result = mysqli_stmt_get_result($stmt_comments);
$comments = mysqli_fetch_all($comments_result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt_comments);
?>
<article>
    <div style="max-width: 1000px; margin: 20px auto; padding: 20px;">
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #1f1f1fff; margin-bottom: 10px;">Community Post</h1>
            <p style="color: #666; font-size: 1.1em;">Full details and discussion</p>
        </div>
        <!-- Post Details -->
        <div style="background: white; border: 2px solid #e1b47aff; border-radius: 10px; padding: 30px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">  
            <!-- Post Header -->
            <div style="margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0;">
                <h2 style="color: #1f1f1fff; margin: 0 0 10px 0;"><?= htmlspecialchars($post['post_title']) ?></h2>
                <p style="color: #666; margin: 0;">
                    Posted by <strong><?= htmlspecialchars($post['user_name']) ?></strong> 
                    on <?= date('M d, Y g:i A', strtotime($post['created_at'])) ?>
                </p>
                <!-- Show status badge -->
                <div style="margin-top: 10px;">
                    <span style="background-color: <?= $post['status'] == 'verified' ? '#3cb371' : ($post['status'] == 'pending' ? '#ffa500' : '#b22222') ?>; 
                                  color: white; padding: 5px 12px; border-radius: 15px; font-size: 0.9em; font-weight: bold;">
                        Status: <?= ucfirst($post['status']) ?>
                    </span>
                </div>
            </div>
            <!-- Post Content -->
            <div style="margin-bottom: 30px;">
                <h3 style="color: #1f1f1fff; margin-bottom: 15px;">Post Content</h3>
                <div style="background: #f9f9f9; border: 1px solid #eee; border-radius: 8px; padding: 20px; line-height: 1.6; color: #333;">
                    <?= nl2br(htmlspecialchars($post['post_content'])) ?>
                </div>
            </div>
            <!-- Admin Action Buttons (Only show to admin and only for unverified posts) -->
            <?php if ($is_admin && $post['status'] != 'verified'): ?>
            <div style="text-align: center; margin-bottom: 30px; padding: 20px; background: #fff0e7ff; border: 2px dashed #e1b47aff; border-radius: 8px;">
                <h3 style="color: #1f1f1fff; margin-bottom: 15px;">Admin Actions</h3>
                <p style="color: #666; margin-bottom: 15px;">This post is currently <strong><?= $post['status'] ?></strong>. You can approve or reject it.</p>
                <a href="verify_comm_process.php?id=<?= $post_id ?>&action=approve" 
                   style="background-color: #3cb371; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; margin-right: 10px; transition: background-color 0.3s;"
                   onmouseover="this.style.backgroundColor='#2e8b57'" 
                   onmouseout="this.style.backgroundColor='#3cb371'">
                    Approve Post
                </a>
                <a href="verify_comm_process.php?id=<?= $post_id ?>&action=reject" 
                   style="background-color: #b22222; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; margin-right: 10px; transition: background-color 0.3s;"
                   onmouseover="this.style.backgroundColor='#8b1a1a'" 
                   onmouseout="this.style.backgroundColor='#b22222'">
                    Reject Post
                </a>
            </div>
            <?php elseif ($is_admin && $post['status'] == 'verified'): ?>
            <div style="text-align: center; margin-bottom: 30px; padding: 15px; background: #f0f9f0; border: 1px solid #3cb371; border-radius: 8px;">
                <p style="color: #2e8b57; margin: 0; font-weight: bold;">
                    ✓ This post has been verified and is visible to all users.
                </p>
            </div>
            <?php endif; ?>
            <!-- Navigation Buttons -->
            <div style="text-align: center;">
                <?php if ($is_admin): ?>
                    <a href="verify_comm.php" 
                       style="background-color: #f0f0f0; color: #333; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; margin-right: 10px; transition: background-color 0.3s;"
                       onmouseover="this.style.backgroundColor='#e0e0e0'" 
                       onmouseout="this.style.backgroundColor='#f0f0f0'">
                        Back to Admin Panel
                    </a>
                <?php endif; ?>
                <a href="community.php" 
                   style="background-color: #e1b47aff; color: black; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; transition: background-color 0.3s;"
                   onmouseover="this.style.backgroundColor='#d4a569'" 
                   onmouseout="this.style.backgroundColor='#e1b47aff'">
                    Back to Community
                </a>
            </div>
        </div>
        <!-- Comments Section -->
        <?php if ($post['status'] == 'verified' || $is_admin): ?>
        <div style="background: white; border: 2px solid #e1b47aff; border-radius: 10px; padding: 30px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2 style="color: #1f1f1fff; margin-bottom: 25px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">
                Comments (<?= count($comments) ?>)
            </h2>
            <!-- Comment Form -->
            <?php if ($is_user_logged_in && $post['status'] == 'verified'): ?>
                <form method="POST" action="view_comm_post.php?id=<?= $post_id ?>" style="margin-bottom: 30px;">
                    <input type="hidden" name="post_id" value="<?= $post_id ?>">
                    <div style="display: flex; gap: 10px; align-items: flex-start;">
                        <textarea name="comment_content" required rows="3" 
                                  style="flex: 1; padding: 15px; border: 1px solid #ddd; border-radius: 5px; resize: vertical; font-size: 1em;"
                                  placeholder="Share your thoughts..."></textarea>
                        <button type="submit" name="submit_comment" 
                                style="background-color: #e1b47aff; color: black; padding: 15px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; white-space: nowrap;">
                            Post Comment
                        </button>
                    </div>
                </form>
            <?php elseif (!$is_user_logged_in && $post['status'] == 'verified'): ?>
                <div style="text-align: center; background: #fff0e7ff; border: 1px solid #e1b47aff; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                    <p style="margin: 0; color: #333;">
                        <a href="user_login.php" style="color: #000000ff; font-weight: bold;">Login</a> to comment on this post.
                    </p>
                </div>
            <?php elseif ($post['status'] != 'verified'): ?>
                <div style="text-align: center; background: #fff0e7ff; border: 1px solid #e1b47aff; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                    <p style="margin: 0; color: #333;">
                        Comments are disabled until this post is verified.
                    </p>
                </div>
            <?php endif; ?>
            <!-- Display Comments -->
            <?php if (count($comments) > 0): ?>
                <div style="space-y-4">
                    <?php foreach ($comments as $comment): ?>
                        <div style="background: #f9f9f9; border: 1px solid #eee; border-radius: 8px; padding: 20px; margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                                <strong style="color: #1f1f1fff; font-size: 1.1em;"><?= htmlspecialchars($comment['user_name']) ?></strong>
                                <span style="color: #999; font-size: 0.9em;">
                                    <?= date('M d, Y g:i A', strtotime($comment['created_at'])) ?>
                                </span>
                            </div>
                            <p style="margin: 0; line-height: 1.6; color: #333; font-size: 1em;">
                                <?= nl2br(htmlspecialchars($comment['comment_content'])) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; background: #f9f9f9; border: 2px dashed #e1b47aff; border-radius: 10px;">
                    <p style="color: #999; margin: 0; font-style: italic; font-size: 1.1em;">
                        <?= $post['status'] == 'verified' ? 'No comments yet. Be the first to comment!' : 'No comments yet.' ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</article>
<?php mysqli_close($condb); ?>
<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>
<?php
session_start();
include('header.php');
include('connection.php');

// Check if user is logged in
$is_user_logged_in = isset($_SESSION['user_lvl']) && ($_SESSION['user_lvl'] == 'user' || $_SESSION['user_lvl'] == 'admin');
$logged_in_id = $is_user_logged_in ? $_SESSION['id'] : null;

// Handle search functionality
$search_query = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_query = mysqli_real_escape_string($condb, trim($_GET['search']));
}


// Build query for fetching posts with search
// In community.php, replace the existing query with:
if (!empty($search_query)) {
    $query_posts = "
        SELECT 
            cp.*,
            u.user_name,
            u.user_id,
            COUNT(cc.comment_id) as comment_count
        FROM 
            community_posts cp
        JOIN 
            user u ON cp.user_id = u.user_id
        LEFT JOIN 
            community_comments cc ON cp.post_id = cc.post_id
        WHERE 
            cp.status = 'verified'
            AND (cp.post_title LIKE '%$search_query%' OR cp.post_content LIKE '%$search_query%')
        GROUP BY 
            cp.post_id
        ORDER BY 
            cp.created_at DESC
    ";
} else {
    $query_posts = "
        SELECT 
            cp.*,
            u.user_name,
            u.user_id,
            COUNT(cc.comment_id) as comment_count
        FROM 
            community_posts cp
        JOIN 
            user u ON cp.user_id = u.user_id
        LEFT JOIN 
            community_comments cc ON cp.post_id = cc.post_id
        WHERE 
            cp.status = 'verified'
        GROUP BY 
            cp.post_id
        ORDER BY 
            cp.created_at DESC
    ";
}

$result_posts = mysqli_query($condb, $query_posts);
$posts = mysqli_fetch_all($result_posts, MYSQLI_ASSOC);
?>

<article>
    <div style="max-width: 1000px; margin: 20px auto; padding: 20px;">
        
        <!-- Page Header -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: #1f1f1fff; margin-bottom: 10px;">Community Discussions</h1>
            <p style="color: #666; font-size: 1.1em;">Share your cooking questions, tips, and experiences with the community!</p>
        </div>

        <!-- Action Bar with Search and New Post Button -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 20px; flex-wrap: wrap;">
            <!-- Search Bar -->
            <div style="flex: 1; min-width: 300px;">
                <form method="GET" action="community.php" style="display: flex; gap: 10px;">
                    <input type="text" name="search" 
                           value="<?= htmlspecialchars($search_query) ?>"
                           placeholder="Search discussions..."
                           style="flex: 1; padding: 12px; border: 2px solid #ccccccff; border-radius: 5px; font-size: 1em;"
                    >
                    <button type="submit" 
                            style="background-color: #e1b47aff; color: black; padding: 12px 20px; border: none; border-radius: 5px; font-size: 1em; cursor: pointer; font-weight: bold;">
                        Search
                    </button>
                    <?php if (!empty($search_query)): ?>
                        <a href="community.php" 
                           style="background-color: #f0f0f0; color: #333; padding: 12px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block;">
                            Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- New Post Button -->
            <?php if ($is_user_logged_in): ?>
                <div>
                    <a href="submit_comm.php" 
                       style="background-color: #e1b47aff; color: black; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; transition: background-color 0.3s;"
                       onmouseover="this.style.backgroundColor='#d4a569'" 
                       onmouseout="this.style.backgroundColor='#e1b47aff'">
                        + New Post
                    </a>
                </div>
            <?php else: ?>
                <div>
                    <a href="user_login.php" 
                       style="background-color: #f0f0f0; color: #666; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block;">
                        Login to Post
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Search Results Info -->
        <?php if (!empty($search_query)): ?>
            <div style="background: #fff0e7ff; border: 1px solid #e1b47aff; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                <p style="margin: 0; color: #333;">
                    <strong>Search results for:</strong> "<?= htmlspecialchars($search_query) ?>"
                    <?php if (count($posts) > 0): ?>
                        <span style="color: #666;">(<?= count($posts) ?> result<?= count($posts) !== 1 ? 's' : '' ?> found)</span>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Posts List -->
        <div style="margin-bottom: 40px;">
            <h2 style="color: #1f1f1fff; border-bottom: 2px solid #e1b47aff; padding-bottom: 10px; margin-bottom: 20px;">
                <?= empty($search_query) ? 'Recent Discussions' : 'Search Results' ?>
            </h2>
            
            <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $post): ?>
                    <div id="post-<?= $post['post_id'] ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; margin-bottom: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        
                        <!-- Post Header -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <h3 style="color: #1f1f1fff; margin: 0 0 5px 0; font-size: 1.3em;">
                                    <p href="view_comm_post.php?id=<?= $post['post_id'] ?>" style="color: inherit; text-decoration: none;">
                                        <?= htmlspecialchars($post['post_title']) ?>
                                    </p>
                                </h3>
                                <p style="color: #666; margin: 0; font-size: 0.9em;">
                                    Posted by <strong><?= htmlspecialchars($post['user_name']) ?></strong> 
                                    on <?= date('M d, Y g:i A', strtotime($post['created_at'])) ?>
                                </p>
                            </div>
                            <div style="background: #f0f0f0; padding: 5px 12px; border-radius: 20px; font-size: 0.9em; color: #666;">
                                <?= $post['comment_count'] ?> <?= $post['comment_count'] == 1 ? 'comment' : 'comments' ?>
                            </div>
                        </div>

                        <!-- Post Content -->
                        <div style="margin-bottom: 20px; line-height: 1.6; color: #333;">
                            <?= nl2br(htmlspecialchars($post['post_content'])) ?>
                        </div>

                        <!-- View Post Link -->
                        <div style="border-top: 1px solid #f0f0f0; padding-top: 20px; text-align: center;">
                            <a href="view_comm_post.php?id=<?= $post['post_id'] ?>" 
                               style="background-color: #e1b47aff; color: black; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block;">
                                View Full Post
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; background: white; border: 2px dashed #e1b47aff; border-radius: 10px;">
                    <h3 style="color: #666; margin-bottom: 10px;">
                        <?= empty($search_query) ? 'No discussions yet' : 'No results found' ?>
                    </h3>
                    <p style="color: #999; margin: 0;">
                        <?php if (empty($search_query)): ?>
                            <?php if ($is_user_logged_in): ?>
                                Be the first to start a discussion!
                            <?php else: ?>
                                <a href="user_login.php" style="color: #000000ff; font-weight: bold;">Login</a> to start the first discussion!
                            <?php endif; ?>
                        <?php else: ?>
                            Try different search terms or <a href="community.php" style="color: #000000ff; font-weight: bold;">browse all discussions</a>.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</article>

<?php
// Close database connection
mysqli_close($condb);
?>

<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>
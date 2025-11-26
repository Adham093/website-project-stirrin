<?php
include('guard_admin.php'); // Only Admin allowed
include('header.php');
include('connection.php');
?>
<article>
    <h2> Admin Dashboard </h2>
    <p>Welcome to the Administrator Dashboard.</p>

    <h3 style="margin-top: 40px;">System Statistics</h3>
    <?php
    $total_users_query = mysqli_query($condb, "SELECT COUNT(*) FROM user");
    $total_recipes_query = mysqli_query($condb, "SELECT COUNT(*) FROM recipe");
    $pending_recipes_query = mysqli_query($condb, "SELECT COUNT(*) FROM recipe WHERE status='pending'");
    $total_community_query = mysqli_query($condb, "SELECT COUNT(*) FROM community_posts");

    $total_users = mysqli_fetch_array($total_users_query)[0];
    $total_recipes = mysqli_fetch_array($total_recipes_query)[0];
    $pending_recipes = mysqli_fetch_array($pending_recipes_query)[0];
    $total_community = mysqli_fetch_array($total_community_query)[0];
    ?>
    <?php 
    // Data check (optional, but good practice)
    if (
        $total_users !== false && 
        $total_recipes !== false && 
        $pending_recipes !== false && 
        $total_community !== false
    ) {
        // Applying the thin-border, collapse styling for a clean summary table
        echo "<table style='width: 90%; max-width: 900px; margin: 20px auto; border-collapse: collapse; text-align: center; background-color: white; border: 1px solid #ccc; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.05);'>";
        
        // Table Header
        echo "<thead style='background-color: #1f1f1fff; color: white;'>";
        echo "<tr>";
        // Corrected headers to match the four data points
        echo "<th style='padding: 15px; border-radius: 8px 0 0 0; border-right: 1px solid #333;'>Total Users</th>";
        echo "<th style='padding: 15px; border-right: 1px solid #333;'>Total Recipes</th>";
        echo "<th style='padding: 15px; border-right: 1px solid #333;'>Pending Verification</th>"; 
        echo "<th style='padding: 15px; border-radius: 0 8px 0 0;'>Community Posts</th>"; 
        echo "</tr>";
        echo "</thead>";
        
        // Table Body - Data Row
        echo "<tbody>";
        echo "<tr>";
        
        // Data Cell 1: Total Users
        echo "<td style='padding: 15px; font-size: 1.5em; font-weight: bold; color: #1f1f1fff; border-right: 1px solid #eee;'>" . htmlspecialchars($total_users) . "</td>";
        
        // Data Cell 2: Total Recipes
        echo "<td style='padding: 15px; font-size: 1.5em; font-weight: bold; color: #1f1f1fff; border-right: 1px solid #eee;'>" . htmlspecialchars($total_recipes) . "</td>";
        
        // Data Cell 3: Pending Verification (Highlighted)
        echo "<td style='padding: 15px; font-size: 1.5em; font-weight: bold;; color: #1f1f1fff; border-right: 1px solid #eee;'><strong>" . htmlspecialchars($pending_recipes) . "</strong></td>";
        
        // Data Cell 4: Total Comments
        echo "<td style='padding: 15px; font-size: 1.5em; font-weight: bold; color: #1f1f1fff;'>" . htmlspecialchars($total_community) . "</td>";
        
        echo "</tr>";
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p style='text-align: center; margin-top: 20px;'>Error fetching system statistics.</p>";
    }
    ?>
    <br>
    
    <div class="admin-menu">
    <h3>Admin Tasks</h3>
    <p>Select a task below to manage the site content and users.</p>    
        <a href="users.php" class="admin-button">Manage Users</a>
        <a href="verify_recipe.php" class="admin-button">Verify Recipe</a>
        <a href="verify_comm.php" class="admin-button">Verify Community</a>
    </div>
</article>

<style>
    /* Admin-specific styling for the dashboard layout and buttons */
    .admin-menu {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin: 40px auto;
        width: 90%;
        max-width: 600px;
    }

    .admin-button {
        display: block;
        padding: 20px;
        text-align: center;
        text-decoration: none;
        color: #fff;
        font-weight: bold;
        border-radius: 8px;
        transition: background-color 0.3s, transform 0.1s;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        font-size: 1.2em;
        letter-spacing: 0.5px;
    }

    /* Assigning colors to the buttons */
    .admin-menu a:nth-child(3) { /* Manage Users */
        background-color: #3b82f6; /* Blue */
    }
    .admin-menu a:nth-child(4) { /* Review Recipes */
        background-color: #10b981; /* Green */
    }
    .admin-menu a:nth-child(5) { /* Moderate Comments */
        background-color: #f59e0b; /* Amber */
    }

    .admin-menu a:nth-child(3):hover {
        background-color: #4a90f8; /* Slightly lighter blue on hover */
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }
    .admin-menu a:nth-child(4):hover {
        background-color: #14c688; /* Slightly lighter green on hover */
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }
    .admin-menu a:nth-child(5):hover {
        background-color: #fbbc05; /* Slightly lighter amber on hover */
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }

    article {
        text-align: center;
    }
</style>

<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
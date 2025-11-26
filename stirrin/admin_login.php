<?php
session_start();
include('header.php');
include('connection.php');

// Check if there's a block message in session
if (isset($_SESSION['block_message'])) {
    echo "<script>alert('" . $_SESSION['block_message'] . "');</script>";
    unset($_SESSION['block_message']);
}
?>
<?php include('style.php'); ?>
<body>
<h2>Admin Login</h2>
<div class="container">
<form action='admin_login_process.php' method='POST'>
    <div class="form-group">
        <label for="id">Admin ID</label>
        <input required placeholder="Enter your admin ID" type="text" name="id">
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input required placeholder="Enter your password" type="password" name="password">
    </div>
    <input type='submit' value='Login'>
</form>
</div>

<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>
<?php
session_start();
include('header.php');
include('connection.php');

if (isset($_SESSION['block_message'])) {
    echo "<script>alert('" . $_SESSION['block_message'] . "');</script>";
    unset($_SESSION['block_message']);
}
?>
<?php include('style.php'); ?>
<body>
<h2>User Login</h2>
<div class="container">
<form action='user_login_process.php' method='POST'>
    <div class="form-group">
        <label for="id">User ID</label>
        <input required placeholder="Enter your user ID" type="text" name="id">
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input required placeholder="Enter your password" type="password" name="password">
    </div>
    <input type='submit' value='Login'>
    <br>
</form>
</div>
<div class="register-link">
        <p>Don't have an account?</p>
        <a href="user_signup.php">Register here</a>
    </div><br><br>

<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
</body>
</html>
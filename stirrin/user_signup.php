<?php
session_start();
include('header.php');
?>
<?php include('style.php'); ?>
<body>
    <h2> Signup Page </h2>
    <div class="container">
<form action='user_signup_process.php' method='POST'>
    <div class="form-group">
    <label for="name">Name</label>
    <input placeholder="Ahmad" type="text" name="name" required>
</div>
    <div class="form-group">
    <label for="id">User ID</label>
    <input placeholder="name001" type="text" name="id" required>
</div>
    <div class="form-group">
    <label for="password">Password</label>
    <input placeholder="12345" type="password" name="password" required>
</div>
    <input type='submit' value='Signup'>
</form>
</div>
<footer>
<hr>
&copy 2025 : Stirrin.com
</footer>
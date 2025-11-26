<?php 
$host_name = "localhost";
$sql_name = "root";
$sql_pswd = "";
$db_name = "stirrin";
$condb = mysqli_connect($host_name,$sql_name,$sql_pswd,$db_name);

if (!$condb) {
    die("Database connection error");
} else {
    echo "<hr>";
} ?>
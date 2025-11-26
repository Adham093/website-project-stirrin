<!DOCTYPE html>
<html>
     <head>
          <title>Stirrin'</title>
          <style>
             *{
                 font-family: Verdana, sans-serif;
             }

             body{
                 background-color : #fef0e7ff;
                 
             }

             header{
                 background-color: #f6f4f0;
                 color :white;
                 text-align:center;
             }
             footer{
                  background-color: #e1b47aff;
                  color:black;
                  text-align:center;
                  padding:25px;
                  align-content:flex-end;
                  font-family: Verdana, sans-serif;
             }

             article{
                 padding: 30px;
                 text-align:center;
             }

             h2{
                 color: black;
                 text-align: center;
                 font-family: Verdana, sans-serif;
                 text-align: center;
             }
             table{
                 background-color: white;
                 width : 100%;
                 border : 15px double black;
                 text-align: center;
             }
             td{
                 padding:10px;
                 align-content : center;
             }
             tr:hover{
                 background-color: #eeffa1;
                 color:grey;
                 
            }

            nav{
                background-color: #e1b47aff;
                padding: 10px;
                text-align: center;
            }

            a{
                background-color: #c3905aff;
                color:black;
                padding : 10px 15px;
                text-decoration:none;
                display:inline-block;
                border-radius: 15px;
                font-family: Verdana, sans-serif;
            }
            a:hover{
                background-color: #a7a7a7ff;
            }

            input,
            select,
            button{
                padding : 5px;
                margin-top:5px;
                border-radius: 10px;
            }

            input[type=submit]{
                background-color: #ffe6caff;
                color:black;
            }

            .respon{
             width:auto;
             height: 100px;
            }
          </style>
     </head>
     <body>
<header>

<img class ='respon' src='img/logo-website.png'>

</header>

<nav>
<?php
if(!empty($_SESSION['user_lvl']) and $_SESSION['user_lvl'] == "admin") {
    echo "
    <a href='index.php'>Home</a>
    <a href='browse.php'>Browse</a>
    <a href='myrecipes.php'>My Recipes</a>
    <a href='submit.php'>Submit Recipe</a>
    <a href='community.php'>Community Page</a>
    <a href='admin.php'>Admin Page</a>
    <a href='logout.php'>Logout</a>
    ";
} else if(!empty($_SESSION['user_lvl']) and $_SESSION['user_lvl'] == "user") {
    echo "
    <a href='index.php'>Home</a>
    <a href='browse.php'>Browse</a>
    <a href='myrecipes.php'>My Recipes</a>
    <a href='submit.php'>Submit Recipe</a>
    <a href='community.php'>Community Page</a>
    <a href='logout.php'>Logout</a>
    ";
} else {
    echo "
    <a href='index.php'>Home</a>
    <a href='user_signup.php'>Signup</a>
    <a href='user_login.php'>User Login</a>
    <a href='admin_login.php'>Admin Login</a>";
} 
?>
</nav>
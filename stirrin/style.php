<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { 
            width: 300px; 
            margin: 50px auto; 
            padding: 20px; 
            border: 2px solid #e1b47aff; 
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 15px; }
        label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 10px; 
            border: 2px solid #ccccccff; 
            border-radius: 5px; 
            box-sizing: border-box;
            font-size: 1em;
        }
        input[type="submit"] {
            width: 100%; 
            background-color: #e1b47aff; 
            color: black; 
            padding: 12px; 
            border: none;
            border-radius: 5px;
            cursor: pointer; 
            margin-top: 10px; 
            font-weight: bold;
            font-size: 1em;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #9b8e7cff;
        }
        h2 {
            text-align: center;
            color: #1f1f1fff;
            margin-bottom: 30px;
        }
        .register-link {
            text-align: center;
            margin-top: 15px;
        }
        .register-link a {
            color: #000000ff;
            font-weight: bold;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
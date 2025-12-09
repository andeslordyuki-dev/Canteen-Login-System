<?php 
include 'users.php';
if (isset($_SESSION['username'])) { header('Location: index.php'); exit(); }

if (isset($_POST['login'])) {
    if (login($_POST['username'], $_POST['password'])) {
        $_SESSION['username'] = $_POST['username'];
        header('Location: index.php'); exit();
    } else {
        echo "<script>alert('Invalid login');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input { 
            display: block; 
            margin-bottom: 10px; 
            font-size: 40px; 
            padding: 5px; 
            color: #777; 
            width: 450px; 
            border: 1px solid #ccc;
        }
        
        button { 
            font-size: 45px; 
            background-color: #eee; 
            border: 1px solid #ccc; 
            padding: 5px 60px; 
            cursor: pointer; 
            margin-top: 5px;
        }

        a { 
            color: purple; 
            font-size: 24px; 
            text-decoration: underline; 
            margin-top: 0px; 
            display: inline-block; 
            font-weight: bold;
        }

        h2 { font-size: 30px; font-weight: normal; margin-bottom: 15px; margin-top: 0; }
    </style>
</head>
<body>
    <h2>Login here</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="username here" required>
        <input type="password" name="password" placeholder="password here" required>
        <button type="submit" name="login">login</button>
    </form>
    <a href="register.php">Register</a>
</body>
</html>
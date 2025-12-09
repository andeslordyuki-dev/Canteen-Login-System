<?php 
include 'users.php';
if (isset($_POST['register'])) {
    if (addUser($_POST['username'], $_POST['password'])) {
        echo "<script>alert('Registered!'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Username taken');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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
            padding: 5px 30px; 
            cursor: pointer; 
            margin-top: 5px;
        }
        
        h2 { font-size: 30px; font-weight: normal; margin-bottom: 15px; margin-top: 0; }
    </style>
</head>
<body>
    <h2>Register here</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="username here" required>
        <input type="password" name="password" placeholder="password here" required>
        <button type="submit" name="register">Register</button>
    </form>
</body>
</html>
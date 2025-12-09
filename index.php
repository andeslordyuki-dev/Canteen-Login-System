<?php
session_start();
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Canteen</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 20px; font-weight: bold; padding: 20px; }
        h1 { font-size: 32px; margin-bottom: 10px; margin-top: 0; }
        h2 { font-size: 32px; margin-top: 15px; margin-bottom: 5px; }
        
        .logout-link { color: purple; text-decoration: underline; font-size: 20px; display: block; margin-bottom: 15px; }
        
        ul { list-style-type: disc; margin-left: 20px; font-size: 20px; margin-bottom: 20px; }
        li { margin-bottom: 5px; }
        
        select, input { font-size: 16px; margin-bottom: 10px; border: 1px solid gray; }
        button { font-size: 16px; cursor: pointer; }
    </style>
</head>
<body>

    <h1>Welcome to the canteen, <span style="color:red"><?php echo $_SESSION['username']; ?></span></h1>

    <h2>Here are the prices:</h2>
    
    <a href="logout.php" class="logout-link">Logout</a>

    <ul>
        <li>Fishball - 30 PHP</li>
        <li>Kikiam - 40 PHP</li>
        <li>Corndog - 50 PHP</li>
    </ul>

    <form method="POST" action="handleform.php"> 
        <label>Choose your order:</label> 
        <select name="order">
            <option value="Fishball">Fishball</option>
            <option value="Kikiam">Kikiam</option>
            <option value="Corndog">Corndog</option>
        </select>
        <br>

        <label>Quantity:</label> <br>
        <input type="number" name="quantity" required style="width: 200px;">
        <br>

        <label>Cash:</label> <br>
        <input type="number" name="cash" required style="width: 200px;">
        <br>

        <button type="submit" name="submit">Submit</button>
    </form>

</body>
</html>
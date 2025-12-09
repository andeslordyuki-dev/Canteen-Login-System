<?php
session_start();
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit(); }

$menu = ["Fishball" => 30, "Kikiam" => 40, "Corndog" => 50];
$order = $_POST['order'];
$qty = $_POST['quantity'];
$cash = $_POST['cash'];

$total = $menu[$order] * $qty;
$change = $cash - $total;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 24px; font-weight: bold; padding: 20px; }
        div { margin-bottom: 25px; } 
    </style>
</head>
<body>
    <?php if ($cash < $total): ?>
        <div style="color: red;">Balance not enough!</div>
    <?php else: ?>
        <div>The total cost is <?php echo $total; ?></div>
        <div>Your change is <?php echo $change; ?></div>
        <div>Thanks for the order! <?php echo $_SESSION['username']; ?></div>
    <?php endif; ?>
</body>
</html>
<?php
$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];
} else {
    die("Error: customer ID is missing.");
}?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>
</head>
<body>
    <h1>Menu:</h1>
    <a href= "menu_items.php?customer_id=<?php echo $customer_id;?>">Place an Order</a><br>
    <a href = "reviews.php?customer_id=<?php echo $customer_id;?>"> Give a review</a> <br>
    <a href = "login.php"> Log Out</a>
</body>
</html>
<?php
$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
}
$agent_sql = "SELECT AgentID FROM Orders where OrderID = $order_id;";
$agent_result = $conn->query($agent_sql);
if ($agent_result->num_rows > 0) {
    $agent_row = $agent_result->fetch_assoc();
    $agent_id = $agent_row['AgentID'];

    $agent_sql2 = "SELECT Name,Phone FROM DeliveryAgents where AgentID = $agent_id;";
    $result = $conn->query($agent_sql2);

if ($result->num_rows > 0) {
    $agent_row = $result->fetch_assoc();
    $agent_name = $agent_row['Name'];
    $agent_phone = $agent_row['Phone'];
    } 
    else {
        die("Error: No delivery agents available.");
    }
    $sql = "SELECT CustomerID FROM Orders WHERE OrderID = '$order_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $customer_id = $row['CustomerID'];
    } else {
        die("Error: No delivery agents available.");
    }
}
else {
    die("Error: Order ID is missing.");
}


?>

<!DOCTYPE html>
<html>
<body>
    <h1>Order Confirmation</h1>
    <p>Thank you for your order! Your order ID is <?php echo $order_id; ?>.</p>
    <p>You're order will be delivered by <?php echo $agent_name; ?>. You can contact them on: <?php echo $agent_phone; ?> </p><br>
    <a href="menu.php?customer_id=<?php echo urlencode($customer_id); ?>">Go to menu</a><br>
</body>
</html>
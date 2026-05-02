<?php
$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['customer_id'], $_POST['item_ids'], $_POST['quantities'])) {
    $customer_id = $_POST['customer_id'];
    $item_ids = $_POST['item_ids']; 
    $quantities = $_POST['quantities']; 

    if (count($item_ids) !== count($quantities)) {
        die("Error: Items and quantities count mismatch.");
    }


    $agent_query = "SELECT AgentID FROM DeliveryAgents ORDER BY RAND() LIMIT 1;";
    $agent_result = $conn->query($agent_query);
    if ($agent_result->num_rows > 0) {
        $agent_row = $agent_result->fetch_assoc();
        $agent_id = $agent_row['AgentID'];
    } else {
        die("Error: No delivery agents available.");
    }

    $sql = "INSERT INTO Orders (CustomerID, OrderDate, AgentID) VALUES (?, NOW(), ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $customer_id, $agent_id);
    if (!$stmt->execute()) {
        die("Error inserting order: " . $stmt->error);
    }
    $order_id = $stmt->insert_id;
    $stmt->close();


    $sql2 = "INSERT INTO OrderDetails (OrderID, ItemID, Quantity) VALUES (?, ?, ?)";
    $stmt2 = $conn->prepare($sql2);
    for ($i = 0; $i < count($item_ids); $i++) {
        $item_id = $item_ids[$i];
        $quantity = $quantities[$i];
        $stmt2->bind_param("iii", $order_id, $item_id, $quantity);
        if (!$stmt2->execute()) {
            die("Error inserting order detail: " . $stmt2->error);
        }
    }
    $stmt2->close();

    session_start();
    unset($_SESSION['cart']);
    $conn->close();

    header("Location: payment.php?order_id=" . $order_id);
    exit();
   
} else {
    die("Error: Missing required form data.");
}



?>

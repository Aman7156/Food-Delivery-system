<?php

$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['order_id'])) {
    die("Error: Order ID is missing.");
}
$order_id = (int)$_GET['order_id'];  

$payment_sql = "SELECT Quantity, ItemID FROM OrderDetails WHERE OrderID = $order_id";
$result = $conn->query($payment_sql);

$total_amount = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $item_id = (int)$row['ItemID'];
        $quantity = (int)$row['Quantity'];

        $price_sql = "SELECT Price FROM MenuItems WHERE ItemID = $item_id";
        $price_result = $conn->query($price_sql);

        if ($price_result && $price_result->num_rows > 0) {
            $price_row = $price_result->fetch_assoc();
            $total_amount += $price_row['Price'] * $quantity;
        } else {
            die("Error fetching item price.");
        }
    }
} else {
    die("No order details found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['payment_method'])) {
        die("Error: Payment method is required.");
    }
    $payment_method = $_POST['payment_method'];

    $valid_methods = ['COD', 'cash', 'card'];

    if (!in_array($payment_method, $valid_methods)) {
        die("Invalid payment method selected.");
    }

    $payment_method = $conn->real_escape_string($payment_method);

    $sql = "INSERT INTO Payments (Amount, OrderID, PaymentMethod) 
            VALUES ($total_amount, $order_id, '$payment_method')";

    if (!$conn->query($sql)) {
        die("Error inserting payment: " . $conn->error);
    }

    if ($payment_method == "COD") {
        header("Location: confirmation.php?order_id=" . $order_id);
        exit();
    } elseif ($payment_method == "card") {
        header("Location: card_details.php?order_id=" . $order_id);
        exit();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Payment Method</title>
</head>
<body>
    <h1>Payment Method</h1>
    <p>Total Amount: €<?php echo htmlspecialchars($total_amount); ?></p>

    <form method="POST" action="">
        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">

        <label>
            <input type="radio" name="payment_method" value="COD" required> Cash on Delivery (COD)
        </label><br>
        <label>
            <input type="radio" name="payment_method" value="card" required> Credit/Debit Card
        </label><br><br>

        <button type="submit">Proceed</button>
    </form>
</body>
</html>

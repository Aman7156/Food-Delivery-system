<?php
$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = null;
$total_amount = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = $_POST['order_id'];
    $card_number = $_POST['card_number'];
    $expiry_date = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];

  
    $sql = "UPDATE Payments SET Status = 'Paid', PaymentMethod = 'card' WHERE OrderID = $order_id";
    if ($conn->query($sql)) {
        header("Location: confirmation.php?order_id=" . $order_id);
        exit();
    } else {
        die("Error updating payment status: " . $conn->error);
    }
} elseif (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $amt_sql = "SELECT Amount FROM Payments WHERE OrderID = $order_id";
    $result = $conn->query($amt_sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $total_amount = $row['Amount'];
    } else {
        die("Error: Order not found.");
    }
} else {
    die("Error: Order ID is missing.");
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
</head>
<body>
    <h1>Payment</h1>
    <p>Total Amount: €<?php echo htmlspecialchars($total_amount); ?></p>
    <form id="payment-form" method="POST">
        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">

        <label for="card-number">Card Number:</label>
        <input type="text" id="card-number" name="card_number" required>
        <br>

        <label for="expiry-date">Expiry Date:</label>
        <input type="text" id="expiry-date" name="expiry_date" required>
        <br>

        <label for="cvv">CVV:</label>
        <input type="password" id="cvv" name="cvv" required maxlength="3">
        <br>

        <button type="submit">Pay Now</button>
    </form>
</body>
</html>

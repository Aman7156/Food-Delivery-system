<?php
session_start();

$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Your cart is empty.");
}

if (!isset($_POST['customer_id'])) {
    die("Error: Customer ID missing.");
}

$customer_id = $_POST['customer_id'];
$cart = $_SESSION['cart'];


$item_ids = implode(",", array_keys($cart));
$sql = "SELECT ItemID, Name, Price FROM MenuItems WHERE ItemID IN ($item_ids)";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Error fetching cart items.");
}

$items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $item_id = $row['ItemID'];
    $qty = $cart[$item_id];
    $row['quantity'] = $qty;
    $row['subtotal'] = $qty * $row['Price'];
    $total += $row['subtotal'];
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
</head>
<body>
    <h1>Checkout</h1>

    <table border="1">
        <tr>
            <th>Item Name</th>
            <th>Price (€)</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['Name']); ?></td>
                <td><?php echo number_format($item['Price'], 2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item['subtotal'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3"><strong>Total</strong></td>
            <td><strong><?php echo number_format($total, 2); ?> €</strong></td>
        </tr>
    </table>

    <form method="POST" action="place_order.php">
    <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer_id); ?>">

    <?php foreach ($cart as $item_id => $qty): ?>
        <input type="hidden" name="item_ids[]" value="<?php echo $item_id; ?>">
        <input type="hidden" name="quantities[]" value="<?php echo $qty; ?>">
    <?php endforeach; ?>

    <button type="submit">Confirm Order</button>
</form>

</body>
</html>

<?php $conn->close(); ?>

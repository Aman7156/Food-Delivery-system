<?php
session_start();
$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];
} elseif (isset($_POST['customer_id'])) {
    $customer_id = $_POST['customer_id'];
} else {
    die("Error: Customer ID is missing.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'], $_POST['quantity'])) {
    $item_id = (int) $_POST['item_id'];
    $quantity = (int) $_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = $quantity;
    }


    header("Location: menu_items.php?customer_id=" . urlencode($customer_id));
    exit();
}


$sql = " SELECT m.ItemID, m.RestaurantID, m.Name AS ItemName, m.Price, r.Name AS RestaurantName
    FROM MenuItems m
    JOIN Restaurants r ON m.RestaurantID = r.RestaurantID
    ORDER BY m.RestaurantID, m.ItemID;
";
$result = $conn->query($sql);
if (!$result) {
    die("Error fetching menu items: " . $conn->error);
}

$menuByRestaurant = [];
while ($row = $result->fetch_assoc()) {
    $menuByRestaurant[$row['RestaurantName']][] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu Items</title>
</head>
<body>
    <h1>Menu Items</h1>

    <?php foreach ($menuByRestaurant as $restaurantName => $items): ?>
        <details>
            <summary><strong><?php echo htmlspecialchars($restaurantName); ?></strong></summary>
            <table border="1" style="margin-top:10px; margin-bottom:20px;">
                <tr>
                    <th>ItemID</th>
                    <th>Item Name</th>
                    <th>Price (€)</th>
                    <th>Quantity</th>
                    <th>Add to Cart</th>
                </tr>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo $item['ItemID']; ?></td>
                        <td><?php echo htmlspecialchars($item['ItemName']); ?></td>
                        <td><?php echo number_format($item['Price'], 2); ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="number" name="quantity" value="1" min="1" required>
                                <input type="hidden" name="item_id" value="<?php echo $item['ItemID']; ?>">
                                <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer_id); ?>">
                        </td>
                        <td>
                                <button type="submit">Add</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </details>
    <?php endforeach; ?>

    <h2>Your Cart</h2>
    <?php if (!empty($_SESSION['cart'])): ?>
        <table border="1">
            <tr>
                <th>Item ID</th>
                <th>Quantity</th>
            </tr>
            <?php foreach ($_SESSION['cart'] as $item_id => $qty): ?>
                <tr>
                    <td><?php echo $item_id; ?></td>
                    <td><?php echo $qty; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <form method="POST" action="checkout.php">
            <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer_id); ?>">
            <br>
            <button type="submit">Checkout</button>
        </form>
    <?php else: ?>
        <p>Cart is empty.</p>
    <?php endif; ?>
</body>
</html>

<?php
$conn->close();
?>

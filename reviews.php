<?php
session_start();

$conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$sql = "SELECT RestaurantID, Name FROM Restaurants";
$result = $conn->query($sql);
if (!$result) {
    die("Error fetching menu items: " . $conn->error);
}

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];
} else {
    die("Error: Customer ID is missing.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['RestaurantID'], $_POST['Rating'])) {
    $restaurant_id = $_POST['RestaurantID'];
    $rating = $_POST['Rating'];
    $review_text = $conn->real_escape_string($_POST['ReviewText']);

    if (empty($restaurant_id) || empty($rating) || empty($review_text)) {
        $confirmation_message = "Error: All fields are required.";
    } elseif ($rating < 1 || $rating > 5) {
        $confirmation_message = "Error: Rating must be between 1 and 5.";
    } else {
$check_restaurant_sql = "SELECT 1 FROM Restaurants WHERE RestaurantID = '$restaurant_id'";
$check_result = $conn->query($check_restaurant_sql);

if ($check_result && $check_result->num_rows > 0) {
    
    $insert_sql = "INSERT INTO Reviews (CustomerID, RestaurantID, Rating,WriteReview) VALUES ('$customer_id', '$restaurant_id', '$rating', '$review_text')";
    if ($conn->query($insert_sql) === TRUE) {
        echo "Thank you! Your review has been successfully submitted.";
    } else {
        echo "Error: Could not insert review. " . $conn->error;
    }
} else {
    echo "Error: The Restaurant ID you entered does not exist.";
}

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>GIVE YOUR REVIEW</title>
</head>
<body>
    <h1>Restaurants</h1>
    <form id="review" action="" method="POST">     
        <center>
            <table border="10">
                <tr>
                    <th>RestaurantID</th>
                    <th>Restaurant Name</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                    <td><?php echo $row['RestaurantID']; ?></td>
                    <td><?php echo $row['Name']; ?></td>

                    </tr>
                <?php } ?>
            </table>
        </center>
        <br>

        <h2>Your review</h2>
        
        <label for="RestaurantID">Restaurant ID</label>
        <input type="number" id="RestaurantID" name="RestaurantID" min="1" required><br><br>

        <label for="Rating">Rating (1-5):</label>
        <input type="number" id="Rating" name="Rating" min="1" max="5" required><br><br>

        <label for="ReviewText">Your Review:</label><br>
        <textarea id="ReviewText" name="ReviewText" rows="4" cols="50" required></textarea><br><br>

        <button type="submit">Place Review</button>
    </form>
    <form method="POST" action="">
        <button type="submit" name="logout">Logout</button>
    </form>


</body>
</html>

<?php
$conn->close();
?>
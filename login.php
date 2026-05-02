<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $customer_name = $_POST['Name'];
    $password = $_POST['Password'];

    $sql = "SELECT CustomerID, password FROM Customers WHERE Name = '$customer_name'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $customer_id = $row['CustomerID'];
            $conn->close();
            header("Location: menu.php?customer_id=" . $customer_id);
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found. Please register first.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php
    if (!empty($error)) {
        echo "<p style='color:red;'>$error</p>";
    }
    ?>

    <form method="POST" action="">
        <label for="Name">Name:</label>
        <input type="text" id="Name" name="Name" required>
        <br><br>
        <label for="Password">Password:</label>
        <input type="password" id="Password" name="Password" required>
        <br><br>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("127.0.0.1", "root", "", "FoodDelivery");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $customer_name = trim($_POST['Name']);
    $password = $_POST['Password'];
    $phone = trim($_POST['Phone']);
    $address = trim($_POST['Address']);
    if (empty($customer_name) || empty($password) || empty($phone) || empty($address)) {
        $error = "Please fill in all fields.";
    } else {
    
        $sql = "SELECT CustomerID FROM customers WHERE Name = '$customer_name'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $error = "User already exists. Please <a href='login.php'>login here</a>.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO Customers (Name, Password, Phone,Address) VALUES ('$customer_name', '$hashed_password','$phone','$address')";

            if ($conn->query($sql) === TRUE) {
                $conn->close();
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed: " . $conn->error;
            }
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="Name">Name:</label>
        <input type="text" id="Name" name="Name" required>
        <label for="Phone">Phone:</label>
        <input type="text" id="Phone" name="Phone" required>
        <br><br>

        <label for="Address">Address:</label>
        <input type="text" id="Address" name="Address" required>
        <br><br>

        <br><br>

        <label for="Password">Password:</label>
        <input type="password" id="Password" name="Password" required>
        <br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a>.</p>
</body>
</html>

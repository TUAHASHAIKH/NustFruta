<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $servername = "localhost";
    $username = "root"; // Replace with your database username
    $password = ""; // Replace with your database password
    $dbname = "nustfruta";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get order ID from the form
    $order_id = $_POST['order_id'];

    // Update order status to delivered
    $sql = "UPDATE orders SET Status = 'Delivered' WHERE OrderID = $order_id";

    if ($conn->query($sql) === TRUE) {
        // Close connection
        $conn->close();
        // Redirect back to manage_orders.php
        header("Location: delivery_boy.php");
        exit();
    } else {
        echo "Error updating order status: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>

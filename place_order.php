<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nustfruta";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['user_name'];
    $contact_number = $_POST['contact_number'];
    $hostel_name = $_POST['hostel_name'];
    $cart_items = json_decode($_POST['cart_items'], true);
    $total_bill = $_POST['total_bill'];

    $conn->begin_transaction();

    try {
        // Insert the order into the orders table
        $sql = "INSERT INTO orders (UserName, ContactNumber, HostelName, TotalBill) VALUES ('$user_name', '$contact_number', '$hostel_name', $total_bill)";
        $conn->query($sql);
        $order_id = $conn->insert_id;

        foreach ($cart_items as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];

            // Insert the order items into the order_items table
            $sql = "INSERT INTO order_items (OrderID, ProductID, Quantity) VALUES ($order_id, $product_id, $quantity)";
            $conn->query($sql);

            // Calculate profit per order
            $purchase_price_sql = "SELECT purchasingprice FROM stocks WHERE ProductID = $product_id";
            $result = $conn->query($purchase_price_sql);
            $row = $result->fetch_assoc();
            $purchase_price = $row['purchasingprice'];

            $selling_price_sql = "SELECT Price FROM products WHERE ProductID = $product_id";
            $result = $conn->query($selling_price_sql);
            $row = $result->fetch_assoc();
            $selling_price = $row['Price'];

            $profit_per_order = ($selling_price - $purchase_price) * $quantity;

            // Insert profit per order into the profit table
            $profit_insert_sql = "INSERT INTO profit (OrderID, ProfitPerOrder, OrderDate) VALUES ($order_id, $profit_per_order, NOW())";
            $conn->query($profit_insert_sql);

            // Update the quantity in the stocks table
            $update_stock_sql = "UPDATE stocks SET Quantity = Quantity - $quantity WHERE ProductID = $product_id";
            $conn->query($update_stock_sql);
        }

        $conn->commit();
        echo "Order placed successfully.";
    } catch (Exception $e) {
        $conn->rollback();
        echo "Failed to place order: " . $e->getMessage();
    }
}

$conn->close();
?>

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
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $purchasing_price = $_POST['purchasing_price'];
    $unit = $_POST['unit'];
    $image_filename = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image'];
        $image_filename = basename($image['name']);
        $target_file = "uploads/" . $image_filename;

        if (move_uploaded_file($image['tmp_name'], $target_file)) {
            // Image successfully uploaded
        } else {
            die("Error uploading image.");
        }
    }

    $sql_product = "INSERT INTO products (ProductName, Price, Unit, ImageFilename) VALUES ('$product_name', $price, '$unit', '$image_filename')";
    if ($conn->query($sql_product) === TRUE) {
        $product_id = $conn->insert_id;
        $sql_stock = "INSERT INTO stocks (ProductID, Quantity, PurchasingPrice) VALUES ($product_id, $stock, $purchasing_price)";
        if ($conn->query($sql_stock) === TRUE) {
            echo "Product added successfully.";
        } else {
            echo "Error: " . $sql_stock . "<br>" . $conn->error;
        }
    } else {
        echo "Error: " . $sql_product . "<br>" . $conn->error;
    }
}

$conn->close();
?>

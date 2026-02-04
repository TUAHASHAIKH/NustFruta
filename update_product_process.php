<?php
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productID = intval($_POST['ProductID']);
    $productName = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $unit = $_POST['unit'];
    $imageFilename = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        $imageFilename = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $imageFilename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Image upload successful
            } else {
                echo "Sorry, there was an error uploading your file.";
                exit();
            }
        } else {
            echo "File is not an image.";
            exit();
        }
    } else {
        // No new image uploaded, keep the current image
        $sql = "SELECT ImageFilename FROM products WHERE ProductID = $productID";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $imageFilename = $row['ImageFilename'];
    }

    $sql = "UPDATE products SET 
            ProductName='$productName', 
            Price='$price', 
            Stock='$stock', 
            Unit='$unit', 
            ImageFilename='$imageFilename'
            WHERE ProductID=$productID";

    if ($conn->query($sql) === TRUE) {
        echo "Product updated successfully.";
    } else {
        echo "Error updating product: " . $conn->error;
    }
}


// Close connection
$conn->close();
?>

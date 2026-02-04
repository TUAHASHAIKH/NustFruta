<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nustfruta";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $sql = "UPDATE products SET is_listed = 0 WHERE ProductID = $product_id";
    if ($conn->query($sql) === TRUE) {
        echo '<script>alert("Product unlisted successfully."); window.location.href = "manage_products.php";</script>';
    } else {
        echo "Error unlisting product: " . $conn->error;
    }
}

$conn->close();
?>

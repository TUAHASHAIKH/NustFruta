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
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];
    $stock = $_POST['stock'];
    $purchasing_price = $_POST['purchasing_price'];
    $image_filename = $_POST['current_image'];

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

    $sql_product = "UPDATE products SET ProductName='$product_name', Price=$price, Unit='$unit', ImageFilename='$image_filename' WHERE ProductID=$product_id";
    if ($conn->query($sql_product) === TRUE) {
        $sql_stock = "UPDATE stocks SET Quantity=$stock, PurchasingPrice=$purchasing_price WHERE ProductID=$product_id";
        if ($conn->query($sql_stock) === TRUE) {
            echo '<script>alert("Product updated successfully."); window.location.href = "manage_products.php";</script>';
        } else {
            echo "Error: " . $sql_stock . "<br>" . $conn->error;
        }
    } else {
        echo "Error: " . $sql_product . "<br>" . $conn->error;
    }
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $sql = "SELECT products.ProductID, ProductName, Price, Unit, ImageFilename, Quantity, PurchasingPrice 
            FROM products 
            JOIN stocks ON products.ProductID = stocks.ProductID 
            WHERE products.ProductID = $product_id";
    $result = $conn->query($sql);
    $product = $result->fetch_assoc();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Edit Product</h1>
        <form action="edit_product.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="product_id" value="<?php echo $product['ProductID']; ?>">
    <div class="form-group">
        <label for="product_name">Product Name:</label>
        <input type="text" class="form-control" id="product_name" name="product_name" value="<?php echo $product['ProductName']; ?>" required>
    </div>
    <div class="form-group">
        <label for="price">Price:</label>
        <input type="text" class="form-control" id="price" name="price" value="<?php echo $product['Price']; ?>" required>
    </div>
    <div class="form-group">
        <label for="unit">Unit:</label>
        <input type="text" class="form-control" id="unit" name="unit" value="<?php echo $product['Unit']; ?>" required>
    </div>
    <div class="form-group">
        <label for="stock">Stock:</label>
        <input type="text" class="form-control" id="stock" name="stock" value="<?php echo $product['Quantity']; ?>" required>
    </div>
    <div class="form-group">
        <label for="purchasing_price">Purchasing Price:</label>
        <input type="text" class="form-control" id="purchasing_price" name="purchasing_price" value="<?php echo $product['PurchasingPrice']; ?>" required>
    </div>
    <div class="form-group">
        <label for="image">Image:</label>
        <input type="file" class="form-control" id="image" name="image">
        <input type="hidden" name="current_image" value="<?php echo $product['ImageFilename']; ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update Product</button>
</form>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

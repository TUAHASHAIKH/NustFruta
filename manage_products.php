<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Manage Products</h1>
        <a href="add_product.php" class="btn btn-success mb-3">Add New Product</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Unit</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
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

            // Fetch products with stock information from the stocks table
            $sql = "SELECT p.ProductID, p.ProductName, p.Price, s.Quantity, p.Unit, p.ImageFilename, p.is_listed
                    FROM products p
                    INNER JOIN stocks s ON p.ProductID = s.ProductID";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['ProductID']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['ProductName']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Price']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Quantity']) . "</td>"; // Changed 'Stock' to 'Quantity'
                    echo "<td>" . htmlspecialchars($row['Unit']) . "</td>";
                    echo "<td><img src='uploads/" . htmlspecialchars($row['ImageFilename']) . "' alt='" . htmlspecialchars($row['ProductName']) . "' style='width: 100px;'></td>";
                    echo "<td>";
                    echo "<a href='edit_product.php?id=" . htmlspecialchars($row['ProductID']) . "' class='btn btn-primary btn-sm'>Edit</a>&nbsp;";
                    echo "<a href='delete_product.php?id=" . htmlspecialchars($row['ProductID']) . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this product?\");'>Delete</a>&nbsp;";
                    if ($row['is_listed']) {
                        echo "<a href='unlist_product.php?id=" . htmlspecialchars($row['ProductID']) . "' class='btn btn-warning btn-sm'>Unlist</a>";
                    } else {
                        echo "<a href='list_product.php?id=" . htmlspecialchars($row['ProductID']) . "' class='btn btn-success btn-sm'>List</a>";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No products found.</td></tr>";
            }

            // Close connection
            $conn->close();
            ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

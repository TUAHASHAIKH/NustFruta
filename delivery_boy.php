<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Manage Orders</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User Name</th>
                    <th>Contact Number</th>
                    <th>Hostel Name</th>
                    <th>Order Date</th>
                    <th>Total Bill</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "nustfruta";

                $conn = new mysqli($servername, $username, $password, $dbname);
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Calculate date 2 days ago
                $twoDaysAgo = date('Y-m-d H:i:s', strtotime('-2 days'));

                $sql = "SELECT * FROM orders WHERE OrderDate >= '$twoDaysAgo'";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['OrderID'] . "</td>";
                        echo "<td>" . $row['UserName'] . "</td>";
                        echo "<td>" . $row['ContactNumber'] . "</td>";
                        echo "<td>" . $row['HostelName'] . "</td>";
                        echo "<td>" . $row['OrderDate'] . "</td>";
                        echo "<td>" . $row['TotalBill'] . "</td>";
                        echo "<td>" . ($row['is_delivered'] == 1 ? 'Delivered' : 'Not Delivered') . "</td>";
                        echo "<td>";
                        if ($row['is_delivered'] != 1) {
                            echo "<form action='update_order_status.php' method='post'>";
                            echo "<input type='hidden' name='order_id' value='" . $row['OrderID'] . "'>";
                            echo "<button type='submit' class='btn btn-primary'>Mark Delivered</button>";
                            echo "</form>";
                        } else {
                            echo "Delivered";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No orders found.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

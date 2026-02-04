<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nustfruta";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "SELECT DATE_FORMAT(OrderDate, '%Y-%m-%d') AS OrderDate, SUM(ProfitPerOrder) AS TotalProfit
            FROM profit
            WHERE DATE(OrderDate) BETWEEN '$start_date' AND '$end_date'
            GROUP BY DATE_FORMAT(OrderDate, '%Y-%m-%d')";

    $result = $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Profits</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">View Profits</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="start_date">Start Date:</label>
                <input type="date" id="start_date" name="start_date" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="end_date">End Date:</label>
                <input type="date" id="end_date" name="end_date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">View Profits</button>
        </form>

        <?php
        if (isset($result)) {
            if ($result->num_rows > 0) {
                echo "<h2 class='mt-4'>Profits from $start_date to $end_date</h2>";
                echo "<table class='table table-bordered'>
                        <thead>
                          <tr>
                            <th>Date</th>
                            <th>Total Profit</th>
                          </tr>
                        </thead>
                        <tbody>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row['OrderDate'] . "</td>
                            <td>" . $row['TotalProfit'] . "</td>
                          </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p class='mt-4'>No profits found for the selected date range.</p>";
            }
        }
        ?>

    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>

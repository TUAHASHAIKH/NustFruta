<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .panel-card {
            margin-bottom: 20px;
        }

        .card-body .btn {
            width: 100%; /* Make all buttons full-width */
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Admin Panel</h1>
        <div class="row">
            <div class="col-md-6">
                <div class="card panel-card">
                    <div class="card-body">
                        <h5 class="card-title">Manage Admins</h5>
                        <p class="card-text">Manage the admins in the system.</p>
                        <a href="manage_admins.php" class="btn btn-primary">Manage Admins</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card panel-card">
                    <div class="card-body">
                        <h5 class="card-title">Manage Products</h5>
                        <p class="card-text">Manage the products in the inventory.</p>
                        <a href="manage_products.php" class="btn btn-primary">Manage Products</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card panel-card">
                    <div class="card-body">
                        <h5 class="card-title">View Profits</h5>
                        <p class="card-text">View and analyze the profits for different time periods.</p>
                        <a href="view_profits.php" class="btn btn-primary">View Profits</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

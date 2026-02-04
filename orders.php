<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nustfruta";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch products
$sql = "SELECT p.*, s.Quantity AS Stock FROM products p INNER JOIN stocks s ON p.ProductID = s.ProductID WHERE p.is_listed = 1";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <title>NUSTFRUTA</title>
</head>
<body>
<?php include("menu.php");?>

<div class="container mt-5">
    <h1 class="mb-4">Menu</h1>
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="uploads/<?php echo $product['ImageFilename']; ?>" class="card-img-top" alt="<?php echo $product['ProductName']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product['ProductName']; ?></h5>
                        <p class="card-text">PKR-<?php echo $product['Price']; ?>/<?php echo $product['Unit']; ?></p>
                        <?php if ($product['Stock'] == 0): ?>
                            <p class="text-danger">Out of Stock</p>
                        <?php elseif ($product['Stock'] < 5): ?>
                            <p class="text-warning">Limited Stock</p>
                        <?php else: ?>
                            <p class="text-success">In Stock</p>
                        <?php endif; ?>
                        <button class="btn btn-primary add-to-cart" data-id="<?php echo $product['ProductID']; ?>">Add to Cart</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <h2 class="mt-5">Cart</h2>
    <div id="cart"></div>
    <p>Total Bill: PKR-<span id="total-bill">0.00</span></p>
    <button class="btn btn-success mt-3" id="checkout-button">Checkout</button>
</div>

<div class="modal" tabindex="-1" role="dialog" id="checkoutModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="checkout-form" action="place_order.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Checkout</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="user_name">Name</label>
                        <input type="text" class="form-control" id="user_name" name="user_name" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_number">Contact Number</label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number" required>
                    </div>
                    <div class="form-group">
                        <label for="hostel_name">Hostel Name</label>
                        <input type="text" class="form-control" id="hostel_name" name="hostel_name" required>
                    </div>
                    <input type="hidden" id="cart_items" name="cart_items">
                    <input type="hidden" id="total_bill" name="total_bill">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Place Order</button>
                    <button type="button"
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        var cart = [];

        function updateCart() {
            var cartHtml = '';
            var totalBill = 0;
            cart.forEach(function(item, index) {
                var itemTotal = item.price * item.quantity;
                totalBill += itemTotal;
                cartHtml += `
                    <div class="cart-item">
                        <span>${item.name} - PKR-${item.price}/${item.unit}</span>
                        <span>Quantity: <input type="number" min="1" value="${item.quantity}" data-index="${index}" class="cart-quantity"></span>
                        <span>Item Total: PKR-${itemTotal.toFixed(2)}</span>
                        <button class="btn btn-danger remove-from-cart" data-index="${index}">Remove</button>
                    </div>
                `;
            });
            $('#cart').html(cartHtml);
            $('#total-bill').text(totalBill.toFixed(2));
            $('#cart_items').val(JSON.stringify(cart));
            $('#total_bill').val(totalBill.toFixed(2));
        }

        $('.add-to-cart').click(function() {
            var productId = $(this).data('id');
            var productCard = $(this).closest('.card');
            var productName = productCard.find('.card-title').text();
            var productPrice = parseFloat(productCard.find('.card-text').text().split('/')[0].substring(4));
            var productUnit = productCard.find('.card-text').text().split('/')[1];
            var productStock = productCard.find('.text-success').length > 0 ? 'In Stock' : (productCard.find('.text-warning').length > 0 ? 'Limited Stock' : 'Out of Stock');

            if (productStock === 'Out of Stock') {
                alert('This product is out of stock');
                return;
            }

            var existingProduct = cart.find(item => item.id == productId);
            if (existingProduct) {
                existingProduct.quantity += 1;
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    unit: productUnit,
                    quantity: 1
                });
            }

            updateCart();
        });

        $(document).on('click', '.remove-from-cart', function() {
            var index = $(this).data('index');
            cart.splice(index, 1);
            updateCart();
        });

        $(document).on('change', '.cart-quantity', function() {
            var index = $(this).data('index');
            var newQuantity = parseInt($(this).val());
            if (newQuantity > 0) {
                cart[index].quantity = newQuantity;
            } else {
                cart.splice(index, 1);
            }
            updateCart();
        });

        $('#checkout-button').click(function() {
            if (cart.length === 0) {
                alert('Your cart is empty');
                return;
            }
            $('#checkoutModal').modal('show');
        });

        $('#checkout-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.post('place_order.php', formData, function(response) {
                alert(response);
                cart = [];
                updateCart();
                $('#checkoutModal').modal('hide');
            });
        });
    });
</script>
<footer>
    <p class="p-3 bg-dark text-white text-center">@NustFruta</p>
</footer>

</body>
</html>

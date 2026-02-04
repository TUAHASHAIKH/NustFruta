<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Add New Product</h1>
        <form id="addProductForm" action="add_product_process.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="product_name">Product Name:</label>
                <input type="text" class="form-control" id="product_name" name="product_name" required>
            </div>
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock:</label>
                <input type="number" class="form-control" id="stock" name="stock" min="0" required>
            </div>
            <div class="form-group">
                <label for="purchasing_price">Purchasing Price:</label>
                <input type="number" class="form-control" id="purchasing_price" name="purchasing_price" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label for="unit">Unit:</label>
                <input type="text" class="form-control" id="unit" name="unit" required>
            </div>
            <div class="form-group">
                <label for="image">Product Image:</label>
                <input type="file" class="form-control-file" id="image" name="image" accept="image/*" required>
                <div id="image_preview" style="margin-top: 10px;"></div>
                <input type="hidden" id="cropped_image" name="cropped_image">
            </div>
            <button type="submit" class="btn btn-primary">Add Product</button>
        </form>
    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script>
        $(document).ready(function () {
            var cropper;

            // Handle image selection and preview
            $('#image').on('change', function (e) {
                var file = e.target.files[0];
                var reader = new FileReader();

                reader.onload = function (event) {
                    $('#image_preview').html('<img id="image_to_crop" src="' + event.target.result + '" style="max-width: 100%; height: auto;" />');
                    cropper = new Cropper(document.getElementById('image_to_crop'), {
                        aspectRatio: 4 / 3,
                        viewMode: 2
                    });
                };

                reader.readAsDataURL(file);
            });

            // Handle form submission
            $('form').on('submit', function (e) {
                e.preventDefault();
                cropper.getCroppedCanvas().toBlob(function (blob) {
                    var formData = new FormData();
                    formData.append('image', blob, $('#image')[0].files[0].name); // Append the original file name
                    formData.append('product_name', $('#product_name').val());
                    formData.append('price', $('#price').val());
                    formData.append('stock', $('#stock').val());
                    formData.append('purchasing_price', $('#purchasing_price').val());
                    formData.append('unit', $('#unit').val());

                    $.ajax({
                        url: 'add_product_process.php', // URL to process the form data
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            alert(response);
                            // Optionally, refresh the product list or add the new product to the table
                            location.reload(); // Simple way to refresh the list
                        },
                        error: function (error) {
                            console.log(error);
                            alert('There was an error adding the product.');
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>

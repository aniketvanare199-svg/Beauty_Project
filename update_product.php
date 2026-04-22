<?php
// Database connection
include 'connection.php'; // Assumes you have a file for database connection

// Fetch product details if editing
$product = null;
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $sql = "SELECT * FROM product1 WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveProduct'])) {
    $product_id = $_POST['product_id'] ?? null;
    $product_name = $_POST['productName'];
    $category_id = $_POST['category_id'];
    $product_price = $_POST['productPrice'];
    $product_description = $_POST['productDescription'];

    // Handle file upload
    $product_img = $product['product_img'] ?? null;
    if (!empty($_FILES['productImage']['name'])) {
        $upload_dir = 'img/';
        $product_img = $upload_dir . basename($_FILES['productImage']['name']);
        move_uploaded_file($_FILES['productImage']['tmp_name'], $product_img);
    }

    if ($product_id) {
        // Update existing product
        $sql = "UPDATE product1 SET product_name = ?, category_id = ?, product_price = ?, product_description = ?, product_img = ? WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siissi", $product_name, $category_id, $product_price, $product_description, $product_img, $product_id);
    } else {
        // Insert new product
        $sql = "INSERT INTO product1 (product_name, category_id, product_price, product_description, product_img, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiss", $product_name, $category_id, $product_price, $product_description, $product_img);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Product saved successfully!'); window.location.href = 'product_list.php';</script>";
    } else {
        echo "<script>alert('Error saving product: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}

// Fetch categories for dropdown
$categories = [];
$sql = "SELECT category_id, category_name FROM category";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(to right, #e3f2fd, #ffffff);
        margin: 0;
        padding: 0;
    }

    .container {
        background-color: #fff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.6s ease-in-out;
        max-width: 650px;
    }

    h2 {
        color: #1976d2;
        font-weight: 600;
        animation: slideDown 0.5s ease-in-out;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #444;
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #ddd;
        transition: all 0.3s ease-in-out;
    }

    .form-control:focus {
        border-color:rgba(25, 118, 210, 0.94);
        box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.2);
    }

    .btn-primary {
        background-color:rgb(43, 143, 243);
        border: none;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .btn-primary:hover {
        background-color:rgb(53, 142, 243);
    }

    img {
        border-radius: 12px;
        margin-top: 10px;
        transition: transform 0.3s ease;
    }

    img:hover {
        transform: scale(1.05);
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: scale(0.95);}
        to {opacity: 1; transform: scale(1);}
    }

    @keyframes slideDown {
        from {opacity: 0; transform: translateY(-20px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Update Product</h2>
    <form id="productForm" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="productName" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="productName" name="productName"
                   value="<?php echo isset($product) ? $product['product_name'] : ''; ?>"
                   placeholder="Enter Product Name" required>
        </div>

        <div class="mb-3">
            <label for="categorySelect" class="form-label">Select Category</label>
            <select class="form-control" id="categorySelect" name="category_id" required>
                <option value="">Choose Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['category_id']; ?>"
                        <?php echo (isset($product) && $product['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                        <?php echo $category['category_name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="productImage" class="form-label">Upload Product Image</label>
            <input type="file" class="form-control" id="productImage" name="productImage">
            <?php if (isset($product) && $product['product_img']): ?>
                <img src="<?php echo $product['product_img']; ?>" alt="Product Image" width="100" class="mt-2">
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="productPrice" class="form-label">Price</label>
            <input type="number" class="form-control" id="productPrice" name="productPrice"
                   value="<?php echo isset($product) ? $product['product_price'] : ''; ?>"
                   placeholder="Enter Product Price" required>
        </div>

        <div class="mb-3">
            <label for="productDescription" class="form-label">Description</label>
            <textarea class="form-control" id="productDescription" name="productDescription"
                      placeholder="Enter Product Description" rows="3" required><?php echo isset($product) ? $product['product_description'] : ''; ?></textarea>
        </div>

        <?php if (isset($product)): ?>
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
        <?php endif; ?>

        <button type="submit" class="btn btn-primary" name="saveProduct">Save Product</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

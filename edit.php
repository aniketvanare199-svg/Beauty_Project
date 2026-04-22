<?php
session_start();
include 'connection.php'; // Ensure this file contains a valid database connection

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Fetch the product details
    $query = "SELECT * FROM product1 WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        die("Product not found.");
    }

    $stmt->close();
} else {
    die("Invalid product ID.");
}

// Handle form submission for updating product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $update_query = "UPDATE product1 SET name = ?, price = ?, description = ? WHERE product_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("sdsi", $name, $price, $description, $product_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Product updated successfully!";
        header("Location: cust_list.php"); // Redirect to product listing page
        exit();
    } else {
        $_SESSION['message'] = "Error updating product.";
    }

    $stmt->close();
}

$conn->close();
?>

<!-- HTML Form to Update Product -->
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="styles.css"> <!-- Ensure you have proper styling -->
</head>
<body>
    <div class="container">
        <h2>Edit Product</h2>
        <form method="POST">
            <label for="name">Product Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

            <label for="price">Price:</label>
            <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>

            <label for="description">Description:</label>
            <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>

            <button type="submit">Update Product</button>
        </form>
    </div>
</body>
</html>

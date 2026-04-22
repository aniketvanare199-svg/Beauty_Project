<?php
include("connection.php"); // Connect to the database

// Check if product ID and quantity are provided
if (isset($_POST['product_id'], $_POST['quantity'], $_POST['product_img'])) {
    $user_id = 1; // Replace with actual user ID from session or authentication
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $product_img = $_POST['product_img'];

    // Insert product into user cart table
    $sql = "INSERT INTO user_cart (user_id, product_id, product_img, quantity, added_at) 
            VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $user_id, $product_id, $product_img, $quantity);

    if ($stmt->execute()) {
        echo "Product added to cart successfully!";
        header("Location: view_product.php?product_id=" . $product_id); // Redirect back to product page
    } else {
        echo "Error adding product to cart: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

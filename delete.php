<?php
session_start();
include 'connection.php'; // Ensure this file contains a valid database connection

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Prepare delete query
    $stmt = $conn->prepare("DELETE FROM product1 WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Product deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting product.";
    }

    $stmt->close();
    $conn->close();
}

// Redirect back to the products list
header("Location: Product.php");
exit();
?>

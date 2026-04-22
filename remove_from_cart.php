<?php
session_start();
include 'connection.php'; // Include database connection

if (isset($_GET['cart_id'])) {
    $cart_id = intval($_GET['cart_id']); // Sanitize input

    // Delete query
    $sql = "DELETE FROM user_cart WHERE cart_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cart_id);
    
    if ($stmt->execute()) {
        // Redirect back with success message
        header("Location: user_cart.php?message=Item removed successfully");
        exit();
    } else {
        // Redirect back with error message
        header("Location: user_cart.php?error=Failed to remove item");
        exit();
    }
} else {
    // Redirect if no cart_id is provided
    header("Location: user_cart.php?error=Invalid request");
    exit();
}
?>

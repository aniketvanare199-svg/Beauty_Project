<?php
session_start();
include 'connection.php'; // Include database connection

if (isset($_GET['buy_id'])) {
    $buy_id = intval($_GET['buy_id']); // Sanitize input

    // Delete query
    $sql = "DELETE FROM user_buy WHERE buy_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $buy_id);
    
    if ($stmt->execute()) {
        // Redirect back with success message
        header("Location: cart_page.php?message=Item removed successfully");
        exit();
    } else {
        // Redirect back with error message
        header("Location: cart_page.php?error=Failed to remove item");
        exit();
    }
} else {
    // Redirect if no cart_id is provided
    header("Location: cart_page.php?error=Invalid request");
    exit();
}
?>

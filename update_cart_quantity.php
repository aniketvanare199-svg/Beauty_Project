<?php
session_start();
include 'connection.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Check if cart_id and action are set
if (isset($_GET['cart_id']) && isset($_GET['action'])) {
    $cart_id = intval($_GET['cart_id']);
    $action = $_GET['action'];
    $user_id = $_SESSION['user_id'];

    // Get the current quantity for this cart item
    $sql = "SELECT quantity FROM user_cart WHERE cart_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $current_quantity = $row['quantity'];

        if ($action === 'increase') {
            $new_quantity = $current_quantity + 1;
        } elseif ($action === 'decrease') {
            $new_quantity = $current_quantity - 1;
        } else {
            // Invalid action
            header("Location: user_cart.php");
            exit();
        }

        // Only update if the new quantity is at least 1
        if ($new_quantity >= 1) {
            $update_sql = "UPDATE user_cart SET quantity = ? WHERE cart_id = ? AND user_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("iii", $new_quantity, $cart_id, $user_id);
            if ($update_stmt->execute()) {
                header("Location: user_cart.php");
                exit();
            } else {
                echo "Error updating quantity: " . $conn->error;
            }
        } else {
            // If quantity would drop below 1, we could either do nothing or remove the item.
            // Let's just keep it at 1 for now, or the user can click 'Remove'.
            header("Location: user_cart.php");
            exit();
        }
    } else {
        // Cart item not found or doesn't belong to the user
        header("Location: user_cart.php");
        exit();
    }
} else {
    // Missing parameters
    header("Location: user_cart.php");
    exit();
}

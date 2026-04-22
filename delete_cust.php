<?php
session_start();
include 'connection.php'; // Ensure this file contains a valid database connection

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Prepare delete query
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "User deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting user.";
    }

    $stmt->close();
    $conn->close();
}

// Redirect back to the user list
header("Location: cust_list.php"); // Change 'cust_list.php' to your actual user listing page
exit();
?>

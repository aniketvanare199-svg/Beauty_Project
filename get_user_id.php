<?php
include 'connection.php';
$sql = "SELECT user_id FROM users LIMIT 1"; 
$result = $conn->query($sql);
if ($row = $result->fetch_assoc()) {
    echo "Found user ID: " . $row['user_id'] . "\n";
} else {
    echo "No users found in database.\n";
}
$conn->close();
?>

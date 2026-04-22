<?php
include 'connection.php';
$sql = "SELECT * FROM category";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["category_id"]. " - Name: " . $row["category_name"]. " - Image: " . $row["category_image"]. "\n";
    }
} else {
    echo "0 results";
}
$conn->close();
?>

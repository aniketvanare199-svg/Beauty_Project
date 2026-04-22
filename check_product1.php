<?php
include 'connection.php';
$sql = "SELECT * FROM product1";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["product_id"]. " - Name: " . $row["product_name"]. " - CatID: " . $row["category_id"]. "\n";
    }
} else {
    echo "0 results";
}
$conn->close();
?>

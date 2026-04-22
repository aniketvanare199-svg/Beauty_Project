<?php
include 'connection.php';
$sql = "DESCRIBE sales";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
$conn->close();
?>

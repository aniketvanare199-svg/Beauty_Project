<?php
include("connection.php");
$result = $conn->query("SHOW COLUMNS FROM customer_bill");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . "\n";
}

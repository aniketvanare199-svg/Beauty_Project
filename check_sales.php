<?php
include 'connection.php';
$res = $conn->query('SELECT product_name, category_id, product_img FROM sales ORDER BY product_id DESC LIMIT 20');
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>

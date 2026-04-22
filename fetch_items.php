<?php
include 'connection.php';

if (isset($_POST['invoice_id'])) {
    $invoice_id = $_POST['invoice_id'];

    $sql = "SELECT item_name, quantity, product_price, total 
            FROM customer_bill_details 
            WHERE invoice_id = '$invoice_id'";
    
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table class='table table-bordered'>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['item_name']) . "</td>
                    <td>" . htmlspecialchars($row['quantity']) . "</td>
                    <td>" . htmlspecialchars($row['product_price']) . "</td>
                    <td>" . htmlspecialchars($row['total']) . "</td>
                  </tr>";
        }
        
        echo "</tbody></table>";
    } else {
        echo "<p class='text-center'>No items found for this order.</p>";
    }
}
?>

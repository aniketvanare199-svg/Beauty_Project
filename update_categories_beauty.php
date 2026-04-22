<?php
include 'connection.php';

$updates = [
    16 => ['Skin Care', 'https://images.pexels.com/photos/3762882/pexels-photo-3762882.jpeg?auto=compress&cs=tinysrgb&w=800'],
    23 => ['Hair Care', 'https://images.pexels.com/photos/3358243/pexels-photo-3358243.jpeg?auto=compress&cs=tinysrgb&w=800'],
    24 => ['Body Care', 'https://images.pexels.com/photos/3571216/pexels-photo-3571216.jpeg?auto=compress&cs=tinysrgb&w=800'],
    25 => ['Makeup', 'https://images.pexels.com/photos/2253835/pexels-photo-2253835.jpeg?auto=compress&cs=tinysrgb&w=800'],
    32 => ['Fragrances', 'https://images.pexels.com/photos/1961795/pexels-photo-1961795.jpeg?auto=compress&cs=tinysrgb&w=800'],
    33 => ['Bath & Shower', 'https://images.pexels.com/photos/6621250/pexels-photo-6621250.jpeg?auto=compress&cs=tinysrgb&w=800'],
    34 => ['Men\'s Grooming', 'https://images.pexels.com/photos/3993323/pexels-photo-3993323.jpeg?auto=compress&cs=tinysrgb&w=800'],
    35 => ['Wellness', 'https://images.pexels.com/photos/4046316/pexels-photo-4046316.jpeg?auto=compress&cs=tinysrgb&w=800'],
    38 => ['Gift Sets', 'https://images.pexels.com/photos/1841841/pexels-photo-1841841.jpeg?auto=compress&cs=tinysrgb&w=800']
];

foreach ($updates as $id => $data) {
    $stmt = $conn->prepare("UPDATE category SET category_name = ?, category_image = ? WHERE category_id = ?");
    $stmt->bind_param("ssi", $data[0], $data[1], $id);
    if ($stmt->execute()) {
        echo "Updated ID $id to $data[0]\n";
    } else {
        echo "Failed to update ID $id: " . $stmt->error . "\n";
    }
}

$conn->close();
?>

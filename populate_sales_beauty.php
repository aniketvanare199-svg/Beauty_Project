<?php
include 'connection.php';

// First, clear existing entries to provide a clean beauty-focused list
$conn->query("TRUNCATE TABLE sales");

$products = [
    [16, 'Glow Radiance Serum', 'https://images.pexels.com/photos/3762882/pexels-photo-3762882.jpeg?auto=compress&cs=tinysrgb&w=800', 899.00, 'Enriched with Vitamin C for an instant facial glow.'],
    [23, 'Argan Hair Oil', 'https://images.pexels.com/photos/3358243/pexels-photo-3358243.jpeg?auto=compress&cs=tinysrgb&w=800', 650.00, 'Smoothing and strengthening treatment for dry hair.'],
    [25, 'Velvet Matte Lipstick', 'https://images.pexels.com/photos/2253835/pexels-photo-2253835.jpeg?auto=compress&cs=tinysrgb&w=800', 499.00, 'Long-lasting, smudge-proof matte finish in Ruby Red.'],
    [24, 'Coconut Body Lotion', 'https://images.pexels.com/photos/3571216/pexels-photo-3571216.jpeg?auto=compress&cs=tinysrgb&w=800', 550.00, 'Deeply hydrates and nourishes skin for 24 hours.'],
    [32, 'Midnight Bloom Perfume', 'https://images.pexels.com/photos/1961795/pexels-photo-1961795.jpeg?auto=compress&cs=tinysrgb&w=800', 2400.00, 'An elegant floral fragrance for evening wear.'],
    [33, 'Sea Salt Scrub', 'https://images.pexels.com/photos/6621250/pexels-photo-6621250.jpeg?auto=compress&cs=tinysrgb&w=800', 399.00, 'Exfoliates and revitalizes skin for a spa-like feel.'],
    [34, 'Beard Grooming Kit', 'https://images.pexels.com/photos/3993323/pexels-photo-3993323.jpeg?auto=compress&cs=tinysrgb&w=800', 1299.00, 'Complete kit with beard oil, wax, and comb.'],
    [35, 'Zen Essential Oils', 'https://images.pexels.com/photos/4046316/pexels-photo-4046316.jpeg?auto=compress&cs=tinysrgb&w=800', 799.00, 'Calming blend of Lavender and Eucalyptus.'],
    [38, 'Royal Spa Gift Set', 'https://images.pexels.com/photos/1841841/pexels-photo-1841841.jpeg?auto=compress&cs=tinysrgb&w=800', 3500.00, 'A complete collection of luxury spa essentials.']
];

foreach ($products as $p) {
    $stmt = $conn->prepare("INSERT INTO sales (category_id, product_name, product_img, product_price, product_description, created_at, user_id) VALUES (?, ?, ?, ?, ?, NOW(), 32)");
    $stmt->bind_param("issds", $p[0], $p[1], $p[2], $p[3], $p[4]);
    if ($stmt->execute()) {
        echo "Inserted: " . $p[1] . "\n";
    } else {
        echo "Error inserting " . $p[1] . ": " . $stmt->error . "\n";
    }
}

$conn->close();
?>

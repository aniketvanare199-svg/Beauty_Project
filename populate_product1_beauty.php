<?php
include 'connection.php';

$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("TRUNCATE TABLE product1");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$beauty_products = [
    // 16: Skin Care
    [16, 'Moisturizing Cream', 'https://images.pexels.com/photos/3762882/pexels-photo-3762882.jpeg?auto=compress&cs=tinysrgb&w=800', 450.00, 'Hydrating cream for all skin types.'],
    [16, 'Face Serum', 'https://images.pexels.com/photos/4046313/pexels-photo-4046313.jpeg?auto=compress&cs=tinysrgb&w=800', 1200.00, 'Vitamin C serum for radiant skin.'],
    // 25: Makeup
    [25, 'Matte Lipstick', 'https://images.pexels.com/photos/2253835/pexels-photo-2253835.jpeg?auto=compress&cs=tinysrgb&w=800', 750.00, 'Long-lasting matte finish in Ruby Red.'],
    [25, 'Foundation', 'https://images.pexels.com/photos/2533266/pexels-photo-2533266.jpeg?auto=compress&cs=tinysrgb&w=800', 1500.00, 'Full coverage liquid foundation.'],
    [25, 'Eye Shadow Palette', 'https://images.pexels.com/photos/208052/pexels-photo-208052.jpeg?auto=compress&cs=tinysrgb&w=800', 1200.00, '12 stunning neutral shades for day and night.'],
    [25, 'Blush', 'https://images.pexels.com/photos/2533266/pexels-photo-2533266.jpeg?auto=compress&cs=tinysrgb&w=800', 850.00, 'Perfect pink glow for your cheeks.'],
    // 23: Hair Care
    [23, 'Herbal Shampoo', 'https://images.pexels.com/photos/3735149/pexels-photo-3735149.jpeg?auto=compress&cs=tinysrgb&w=800', 350.00, 'Sulfate-free cleansing formula for natural shine.'],
    [23, 'Conditioner', 'https://images.pexels.com/photos/3735158/pexels-photo-3735158.jpeg?auto=compress&cs=tinysrgb&w=800', 400.00, 'Deep conditioning for silk hair and volume.'],
    // 32: Fragrances
    [32, 'Floral Perfume', 'https://images.pexels.com/photos/1961795/pexels-photo-1961795.jpeg?auto=compress&cs=tinysrgb&w=800', 2500.00, 'Sweet and summer floral scent that lasts all day.'],
    // 24: Body Care
    [24, 'Body Lotion', 'https://images.pexels.com/photos/3571216/pexels-photo-3571216.jpeg?auto=compress&cs=tinysrgb&w=800', 500.00, 'Nourishing aloe vera body milk for smooth skin.']
];

foreach ($beauty_products as $p) {
    $stmt = $conn->prepare("INSERT INTO product1 (category_id, product_name, product_img, product_price, product_description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issds", $p[0], $p[1], $p[2], $p[3], $p[4]);
    if ($stmt->execute()) {
        echo "Inserted into product1: " . $p[1] . "\n";
    } else {
        echo "Error: " . $stmt->error . "\n";
    }
}

$conn->close();
?>

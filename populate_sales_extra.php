<?php
include 'connection.php';

// Disable foreign key checks to make truncation easier
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// Fetch a valid user_id
$user_res = $conn->query("SELECT user_id FROM users LIMIT 1");
$uid_row = $user_res->fetch_assoc();
$uid = $uid_row['user_id'];

// Addition of items to 'sales' table for 'Products for Sale' page
$items = [
    // Bath & Shower (from product1 categories)
    ['Chamomile Body Wash', 'https://images.pexels.com/photos/3736399/pexels-photo-3736399.jpeg?auto=compress&cs=tinysrgb&w=600', 350.00, 'Soothing body wash with natural chamomile extracts.'],
    ['Eucalyptus Bath Salts', 'https://images.pexels.com/photos/6621360/pexels-photo-6621360.jpeg?auto=compress&cs=tinysrgb&w=600', 450.00, 'Revitalizing bath salts for a spa-like experience.'],
    
    // Men's Grooming
    ['Sandalwood Beard Oil', 'https://images.pexels.com/photos/4555021/pexels-photo-4555021.jpeg?auto=compress&cs=tinysrgb&w=600', 599.00, 'Premium beard oil with a classic sandalwood scent.'],
    ['Cooling Shave Gel', 'https://images.pexels.com/photos/4554854/pexels-photo-4554854.jpeg?auto=compress&cs=tinysrgb&w=600', 299.00, 'Soothes skin for a close, comfortable shave.'],
    
    // Wellness
    ['Lavender Essential Oil', 'https://images.pexels.com/photos/4041392/pexels-photo-4041392.jpeg?auto=compress&cs=tinysrgb&w=600', 499.00, '100% pure lavender essential oil for relaxation.'],
    ['Yoga Mist Spray', 'https://images.pexels.com/photos/4056535/pexels-photo-4056535.jpeg?auto=compress&cs=tinysrgb&w=600', 349.00, 'Refreshing mist for your yoga mat and atmosphere.'],
    
    // Gift Sets
    ['Ultimate Spa Hamper', 'https://images.pexels.com/photos/6621437/pexels-photo-6621437.jpeg?auto=compress&cs=tinysrgb&w=600', 2499.00, 'The perfect gift for total body relaxation.'],
    ['Mini Travel Glow Kit', 'https://images.pexels.com/photos/3618606/pexels-photo-3618606.jpeg?auto=compress&cs=tinysrgb&w=600', 899.00, 'Compact essentials for glowing skin on the go.']
];

foreach ($items as $item) {
    $stmt = $conn->prepare("INSERT INTO sales (user_id, product_name, product_img, product_price, product_description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issds", $uid, $item[0], $item[1], $item[2], $item[3]);
    if ($stmt->execute()) {
        echo "Inserted: " . $item[0] . "\n";
    } else {
        echo "Error: " . $conn->error . "\n";
    }
}

$conn->query("SET FOREIGN_KEY_CHECKS = 1");
?>

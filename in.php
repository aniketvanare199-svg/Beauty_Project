order
<?php
// Include database connection
include 'connection.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveProduct'])) {
    // Retrieve form data
    $productName = $conn->real_escape_string($_POST['productName']);
    $categoryId = intval($_POST['category_id']);
    $productPrice = floatval($_POST['productPrice']);
    $productDescription = $conn->real_escape_string($_POST['productDescription']);
    $productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;

    // Image upload handling
    $targetDir = "img/";
    $productImage = null;

    if (!empty($_FILES["productImage"]["name"])) {
        $imageName = basename($_FILES["productImage"]["name"]);
        $imageTmpName = $_FILES["productImage"]["tmp_name"];
        $imageSize = $_FILES["productImage"]["size"];
        $imageExtension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        $allowedTypes = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($imageExtension, $allowedTypes)) {
            die("Only JPG, JPEG, PNG, and GIF files are allowed.");
        }

        if ($imageSize > 5000000) {
            die("File is too large (max: 5MB).");
        }

        $targetFile = $targetDir . time() . "_" . $imageName;

        if (move_uploaded_file($imageTmpName, $targetFile)) {
            $productImage = $targetFile;
        } else {
            die("Error uploading file.");
        }
    }

    // Insert or update product in sales table
    if ($productId) {
        // Update existing product
        $sql = "UPDATE sales SET 
                product_name = '$productName', 
                category_id = '$categoryId', 
                product_price = '$productPrice', 
                product_description = '$productDescription'";
        
        if ($productImage) {
            $sql .= ", product_img = '$productImage'";
        }

        $sql .= " WHERE order_id = '$productId'";
    } else {
        // Insert new product
        $sql = "INSERT INTO sales (category_id, product_name, product_img, product_price, product_description) 
                VALUES ('$categoryId', '$productName', '$productImage', '$productPrice', '$productDescription')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product added successfully!'); window.location.href='order.php';</script>";
    } else {
        die("Error: " . $conn->error);
    }
}
?>





user_sale
<?php
// Start the session
session_start();

// Include the database connection file
include 'connection.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['name'])) {
    header("Location: user_login.php");
    exit();
}

// Retrieve user details from session
$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Ensure database connection exists
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch products from the sales table
$sql = "SELECT order_id, category_id, product_name, product_img, product_price, product_description FROM sales";
$products_result = $conn->query($sql);

// Check for SQL errors
if (!$products_result) {
    die("Error in SQL query: " . $conn->error);
}
?>



<div class="container my-5">
    <h1 class="text-center mb-4">Available Products</h1>
    <div class="row g-4">
        <?php if ($products_result->num_rows > 0): ?>
            <?php while ($product = $products_result->fetch_assoc()): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card product-card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($product['product_img']) ?>" 
                            alt="<?= htmlspecialchars($product['product_name']) ?>" 
                            class="card-img-top product-image">
                        <div class="card-body text-center d-flex flex-column justify-content-between">
                            <h5 class="card-title"><?= htmlspecialchars($product['product_name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($product['product_description']) ?></p>
                            <p class="text-success"><strong>Price:</strong> ₹<?= htmlspecialchars($product['product_price']) ?></p>
                            <a href="sale_view_prod.php?order_id=<?= $product['order_id'] ?>" class="btn btn-primary mt-auto">View product</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No products available.</p>
        <?php endif; ?>
    </div>
 
    



    sale_view_prod
    <?php
// Start the session
session_start();

// Include the database connection file
include 'connection.php';

// Check if the user is logged in by verifying session variables
if (!isset($_SESSION['user_id']) || !isset($_SESSION['name'])) {
    // If the session variables are not set, redirect to the login page
    header("Location: user_login.php");
    exit();
}

// Retrieve user details from session
$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Check if the product ID is provided in the URL
if (!isset($_GET['order_id'])) {
    // If no product ID is provided, redirect to the sale page
    header("Location: user_sale.php");
    exit();
}

// Fetch product details from the database
$order_id = intval($_GET['order_id']);
$sql = "SELECT * FROM sales WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // If no product is found, redirect to the sale page
    header("Location: user_sale.php");
    exit();
}

$product = $result->fetch_assoc();
?>

<div class="container my-5">
    <div class="product-container">
        <img src="<?= htmlspecialchars($product['product_img']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" class="product-img">

        <div class="product-info">
            <h2><?= htmlspecialchars($product['product_name']) ?></h2>
            <p><strong>Price: ₹</strong> <?= htmlspecialchars($product['product_price']) ?></p>
            <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($product['product_description'])) ?></p>

            <form action="" method="POST">
                <!-- Add to Cart Button with Popup Confirmation -->
                <button type="button" class="btn btn-primary" onclick="confirmAddToCart()">Add to Cart</button>
                <!-- Cancel Button -->
                <button type="button" class="btn btn-danger" onclick="window.location.href='user_sale.php'">Cancel</button>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for Popup -->
<script>
function confirmAddToCart() {
    let confirmation = confirm("Do you want to add this product to your cart?");
    if (confirmation) {
        window.location.href = "user_cart.php"; // Redirect to cart page
    }
}
</script>



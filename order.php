<?php
session_start();
include 'connection.php';

// Check if user is logged in and session values exist
if (!isset($_SESSION['user_id'], $_SESSION['name'], $_SESSION['email'], $_SESSION['mobile'])) {
  die("User session not found. Please login first.");
}

// Fetch session values
$userId = $_SESSION['user_id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$mobile = $_SESSION['mobile'];

// Load product info if editing
$product = [];
if (isset($_GET['product_id'])) {
  $id = intval($_GET['product_id']);
  $stmt = $conn->prepare("SELECT * FROM sales WHERE product_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
  }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['saveProduct'])) {
  // Retrieve form data
  $productName = $conn->real_escape_string($_POST['productName']);
  $categoryId = intval($_POST['category_id']);
  $productPrice = floatval($_POST['productPrice']);
  $productDescription = $conn->real_escape_string($_POST['productDescription']);
  $createdAt = date("Y-m-d H:i:s");

  // Handle file upload
  $targetDir = "img/";
  $productImage = "";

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

  // Insert into sales table
  $sql = "INSERT INTO sales (
                product_name, category_id, product_price, 
                product_description, product_img, created_at, user_id
            ) VALUES (
                '$productName', '$categoryId', '$productPrice',
                '$productDescription', '$productImage', '$createdAt', '$userId'
            )";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Sale product added successfully!'); window.location.href='order.php';</script>";
  } else {
    die("Error: " . $conn->error);
  }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Veloura Admin</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="vendors/feather/feather.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Global Font */
    body {
      font-family: 'Inter', sans-serif;
    }

    /* Card Styling */
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
      padding: 25px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: rgb(143, 202, 236);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 16px 40px rgba(243, 11, 11, 0.9);
    }
  </style>


</head>

<body>
  <div class="container-scroller">
    <!-- Navbar -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="index.html"><img src="images/download.jpeg" class="mr-2" alt="logo" /></a>
        <a class="navbar-brand brand-logo-mini" href="index.html"><img src="images/download.jpeg" alt="logo" /></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
          <li class="nav-item nav-search d-none d-lg-block">
            <!-- <div class="input-group">
              <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                <span class="input-group-text" id="search">
                  <i class="icon-search"></i>
                </span>
              </div>
              <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div> -->
            <span class="navbar-brand font-weight-bold" style="font-size: 28px; color: black;">
              Veloura
            </span>
          </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <!-- <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
              <i class="icon-bell mx-0"></i>
              <span class="count"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
              <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p> -->
          <!-- Notification items go here -->
          <!-- </div>
          </li>
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="images/faces/face28.jpg" alt="profile" />
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li> -->
          <li class="nav-item nav-settings d-none d-lg-flex">
            <a class="nav-link" href="#">
              <!-- Settings icon -->
            </a>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>

    <!-- Page Body Wrapper -->
    <div class="container-fluid page-body-wrapper">
      <!-- Sidebar -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="navs-item">
            <a class="nav-link" href="index.html">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">DASHBOARD</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="icon-layout menu-icon"></i>
              <span class="menu-title">MASTER</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="Category.php">Add products category</a></li>
                <li class="nav-item"> <a class="nav-link" href="Product.php">List of products</a></li>
                <li class="nav-item"> <a class="nav-link" href="Product_list.php">Add products</a></li>

              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
              <i class="icon-bar-graph menu-icon"></i>
              <span class="menu-title">MESSAGE</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="charts">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="adm_msg_list.php">Message list</a></li>
              </ul>
            </div>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="buy_prod.php">
              <i class="icon-paper menu-icon"></i>
              <span class="menu-title">PRODUCT</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="delivery_status.php">
              <i class="icon-paper menu-icon"></i>
              <span class="menu-title">ORDER STATUS</span>
            </a>
          </li>


          <li class="nav-item">
            <a class="nav-link" href="logout.php">
              <i class="icon-paper menu-icon"></i>
              <span class="menu-title">LOG OUT</span>
            </a>
          </li>
        </ul>
      </nav>

      <!-- Main Panel -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Add Product to Sale</h4>

                  <!-- Product Form -->
                  <form id="productForm" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                      <label for="productName" class="form-label">Product Name</label>
                      <input type="text" class="form-control" id="productName" name="productName"
                        value="<?php echo isset($product['product_name']) ? $product['product_name'] : ''; ?>"
                        placeholder="Enter Product Name" required>
                    </div>

                    <div class="mb-3">
                      <label for="categorySelect" class="form-label">Select Category</label>
                      <select class="form-control" id="categorySelect" name="category_id" required>
                        <option value="">Choose Category</option>
                        <?php
                        $sql = "SELECT category_id, category_name FROM category";
                        $result = $conn->query($sql);
                        if ($result && $result->num_rows > 0) {
                          while ($row = $result->fetch_assoc()) {
                            $selected = (isset($product['category_id']) && $product['category_id'] == $row['category_id']) ? 'selected' : '';
                            echo "<option value='" . htmlspecialchars($row['category_id']) . "' $selected>" . htmlspecialchars($row['category_name']) . "</option>";
                          }
                        } else {
                          echo "<option value=''>No Categories Found</option>";
                        }
                        ?>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="productImage" class="form-label">Upload Product Image</label>
                      <input type="file" class="form-control" id="productImage" name="productImage" <?php echo isset($product['product_img']) ? '' : 'required'; ?>>
                      <?php if (isset($product['product_img'])): ?>
                        <img src="<?php echo $product['product_img']; ?>" alt="Product Image" width="100">
                      <?php endif; ?>
                    </div>

                    <div class="mb-3">
                      <label for="productPrice" class="form-label">Price</label>
                      <input type="number" class="form-control" id="productPrice" name="productPrice"
                        value="<?php echo isset($product['product_price']) ? $product['product_price'] : ''; ?>"
                        placeholder="Enter Product Price" required>
                    </div>

                    <div class="mb-3">
                      <label for="productDescription" class="form-label">Description</label>
                      <textarea class="form-control" id="productDescription" name="productDescription" rows="3"
                        placeholder="Enter Product Description"><?php echo isset($product['product_description']) ? $product['product_description'] : ''; ?></textarea>
                    </div>

                    <!-- Hidden product_id field -->
                    <input type="hidden" name="product_id" value="<?php echo isset($product['product_id']) ? $product['product_id'] : ''; ?>">

                    <button type="submit" class="btn btn-primary" name="saveProduct">Save Product</button>
                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Plugins:js -->
      <script src="vendors/js/vendor.bundle.base.js"></script>
      <!-- Plugin js for this page -->
      <script src="vendors/chart.js/Chart.min.js"></script>
      <script src="vendors/datatables.net/jquery.dataTables.js"></script>
      <script src="vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
      <!-- Custom js for this page -->
      <script src="js/off-canvas.js"></script>
      <script src="js/hoverable-collapse.js"></script>
      <script src="js/template.js"></script>
      <script src="js/settings.js"></script>
      <script src="js/todolist.js"></script>
      <script src="js/dashboard.js"></script>
</body>

</html>
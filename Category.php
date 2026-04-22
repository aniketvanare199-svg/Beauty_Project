<?php
// Database connection (replace with your credentials)

include("connection.php"); // Connect to the database

if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST) && $_SERVER['CONTENT_LENGTH'] > 0) {
  echo "<script>alert('Error: The uploaded file is too large! It exceeds the server maximum upload limit.'); window.location.href='Category.php';</script>";
} elseif (isset($_POST['saveCategory'])) {
  $categoryName = mysqli_real_escape_string($conn, $_POST['categoryName']);

  if (isset($_FILES['categoryImage']) && $_FILES['categoryImage']['error'] == 0) {
    $image = $_FILES['categoryImage'];
    $imageName = $image['name'];
    $imageTmpName = $image['tmp_name'];
    $imageType = $image['type'];

    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];

    if (in_array($imageType, $allowedTypes)) {
      $imageNewName = uniqid('', true) . "." . pathinfo($imageName, PATHINFO_EXTENSION);
      $imageDestination = "img/" . $imageNewName;

      if (move_uploaded_file($imageTmpName, $imageDestination)) {
        $stmt = $conn->prepare("INSERT INTO category (category_name, category_image) VALUES (?, ?)");
        $stmt->bind_param("ss", $categoryName, $imageDestination);

        if ($stmt->execute()) {
          echo "<script>alert('New category saved successfully!'); window.location.href='Category.php';</script>";
        } else {
          echo "<script>alert('Error: " . $stmt->error . "'); window.location.href='Category.php';</script>";
        }
        $stmt->close();
      } else {
        echo "<script>alert('Error uploading the image. Please check directory permissions.'); window.location.href='Category.php';</script>";
      }
    } else {
      echo "<script>alert('Invalid image type. Only JPG, JPEG, and PNG files are allowed.'); window.location.href='Category.php';</script>";
    }
  } else {
    echo "<script>alert('Please upload a valid image. It might be too large or corrupted.'); window.location.href='Category.php';</script>";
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
    /* Font and Page Background */
    body {
      font-family: 'Inter', sans-serif;
      background: #f4f7fa;
      color: #2c3e50;
    }

    /* Modal Styling */
    .modal-content {
      border-radius: 20px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
      animation: slideInUp 0.4s ease;
    }

    .modal-header {
      background-color: #2980b9;
      color: #fff;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }

    .modal-title {
      font-weight: 600;
      font-size: 1.5rem;
    }

    .btn-close {
      background-color: #fff;
      border-radius: 50%;
      padding: 5px;
    }

    /* Form Inputs */
    .form-control {
      border-radius: 12px;
      padding: 10px 14px;
      border: 1px solid #ccc;
      transition: all 0.3s ease-in-out;
    }

    .form-control:focus {
      border-color: #3498db;
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.2);
    }

    /* Buttons */
    .btn {
      border-radius: 12px;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .btn-primary {
      background-color: #2980b9;
      border: none;
    }

    .btn-primary:hover {
      background-color: #216a94;
      transform: translateY(-2px);
    }

    .btn-secondary:hover,
    .btn-warning:hover,
    .btn-danger:hover {
      transform: scale(1.05);
    }

    /* Table Styling */
    .table {
      background-color: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
      animation: fadeIn 0.6s ease-in;
    }

    .table th {
      background-color: #3498db;
      color: white;
      font-weight: 600;
      vertical-align: middle;
      text-align: center;
    }

    .table td {
      vertical-align: middle;
      text-align: center;
      font-size: 0.95rem;
    }

    /* Image Preview in Table */
    .img-fluid {
      border-radius: 10px;
      transition: transform 0.3s ease;
    }

    .img-fluid:hover {
      transform: scale(1.05);
    }

    /* Title & Section */
    h4.text-center {
      font-weight: 600;
      color: #2c3e50;
      margin-top: 40px;
      margin-bottom: 20px;
      position: relative;
    }

    h4.text-center::after {
      content: '';
      width: 50px;
      height: 3px;
      background-color: #3498db;
      display: block;
      margin: 8px auto 0 auto;
      border-radius: 3px;
    }

    /* Animation Keyframes */
    @keyframes slideInUp {
      from {
        transform: translateY(30px);
        opacity: 0;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(0.98);
      }

      to {
        opacity: 1;
        transform: scale(1);
      }
    }
  </style>


</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="dash.php"><img src="images/download.jpeg" class="mr-2" alt="logo" /></a>
        <a class="navbar-brand brand-logo-mini" href="dash.php"><img src="images/download.jpeg" alt="logo" /></a>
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
            </a> -->
          <!-- <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
              <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
            </div> -->
          </li>
          <!-- <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="images/faces/face28.jpg" alt="profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li> -->
          <li class="nav-item nav-settings d-none d-lg-flex">
            <a class="nav-link" href="#"></a>
          </li>
        </ul>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas shadow-lg" class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="dash.php">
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
                <li class="nav-item"> <a class="nav-link" href="Category.php">Add beauty category</a></li>
                <li class="nav-item"> <a class="nav-link" href="Product.php"> List of products</a></li>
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
          <!-- <li class="nav-item">
            <a class="nav-link" href="pages/documentation/documentation.html">
              <i class="icon-paper menu-icon"></i>
              <span class="menu-title">Documentation</span>
            </a>
          </li> -->
        </ul>
      </nav>
      <!-- Footer section -->
      <!-- <div class="footer">
        
      </div> -->




      <br><br>
      <hr>

      <div class="container mt-5">
        <div class="container mt-5">
          <!-- Button to trigger modal -->
          <div class="d-flex justify-content-center mb-4">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">Add Category</button>
          </div>

          <!-- Modal -->
          <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="categoryModalLabel">Add Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <!-- Category Form -->
                  <form id="categoryForm" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                      <label for="categoryName" class="form-label">Category Name</label>
                      <input type="text" class="form-control" id="categoryName" name="categoryName" placeholder="Enter Category Name" required>
                    </div>
                    <div class="mb-3">
                      <label for="categoryImage" class="form-label">Upload Category Image</label>
                      <input type="file" class="form-control" id="categoryImage" name="categoryImage" required>
                    </div>
                  </form>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" name="saveCategory" form="categoryForm">Save Category</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Display Categories from Database -->
        <h4 class="mb-4 text-center">Categories</h4>
        <div class="table-responsive">
          <table class="table table-striped table-bordered table-hover mx-auto" style="width: 100%; max-width: 1200px;">
            <thead class="thead-dark">
              <tr>
                <th>Category ID</th>
                <th>Category Name</th>
                <th>Category Image</th>
                <th> EDIT/DELETE </th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Assuming the database connection is already established
              $sql = "SELECT * FROM category";
              $result = $conn->query($sql);
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr>";
                  echo "<td>" . $row['category_id'] . "</td>";
                  echo "<td>" . $row['category_name'] . "</td>";
                  echo "<td><img src='" . $row['category_image'] . "' width='100' height='100' class='img-fluid' alt='Category Image' /></td>";
                  echo "<td><a href='edit_category.php?id=" . $row['category_id'] . "' class='btn btn-warning'>Edit</a>
                      <a href='delete_category.php?id=" . $row['category_id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this category?\")'>Delete</a></td>";
                  echo "</tr>";
                }
              } else {
                echo "<tr><td colspan='4'>No categories found.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>


      <!-- Bootstrap JS (Required for Modal) -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>


    </div>
  </div>

  <!-- plugins:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="vendors/chart.js/Chart.min.js"></script>
  <script src="vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="js/dataTables.select.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/dashboard.js"></script>
  <script src="js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
</body>

</html>
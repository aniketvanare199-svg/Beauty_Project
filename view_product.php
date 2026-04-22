<?php
// Start the session
session_start();


// Include database connection
include("connection.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
  echo "<script>alert('Please log in to continue.'); window.location.href='user_login.php';</script>";
  exit();
}
print_r($_SESSION);
// Retrieve user details from session
$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$mobile = isset($_SESSION['mobile']) ? $_SESSION['mobile'] : "Not set"; // ✅ Set mobile properly

// Get the selected product ID
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

if ($product_id > 0) {
  // Fetch product details
  $sql = "SELECT product_name, product_price, product_description, product_img FROM product1 WHERE product_id = ?";
  $stmt = $conn->prepare($sql);

  if (!$stmt) {
    die("Database error: " . $conn->error);
  }

  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();

    // Store product price in session
    $_SESSION['product_price'] = $product['product_price'];

    // Add to Cart Logic
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
      $quantity = 1;
      $product_img = $product['product_img'];
      $product_price = $product['product_price']; // ✅ Fetch product price
      $added_at = date('Y-m-d H:i:s');

      // Insert into `user_cart` table (Now includes product_price)
      $sql_insert = "INSERT INTO user_cart (user_id, product_id, product_img, quantity, added_at, product_price) 
                           VALUES (?, ?, ?, ?, ?, ?)";
      $stmt_insert = $conn->prepare($sql_insert);

      if (!$stmt_insert) {
        die("Insert error: " . $conn->error);
      }

      // ✅ Bind product_price (decimal type)
      $stmt_insert->bind_param("iisisd", $user_id, $product_id, $product_img, $quantity, $added_at, $product_price);

      if ($stmt_insert->execute()) {
        echo "<script>alert('Product added to cart successfully!'); window.location.href='user_cart.php';</script>";
      } else {
        echo "<script>alert('Error adding product to cart');</script>";
      }
      $stmt_insert->close();
    }
  } else {
    echo "<script>alert('Product not found'); window.location.href='product_list.php';</script>";
  }
  $stmt->close();
} else {
  echo "<script>alert('Invalid product ID'); window.location.href='product_list.php';</script>";
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Veloura User</title>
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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    /* Global Styles */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f2f5f9;
      color: #2c3e50;
    }

    /* Container */
    .product-container {
      display: flex;
      flex-direction: column;
      gap: 30px;
      background-color: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(255, 143, 171, 0.15);
      padding: 30px;
      max-width: 1000px;
      margin: auto;
      animation: fadeSlide 0.6s ease-in-out;
    }

    @media (min-width: 768px) {
      .product-container {
        flex-direction: row;
        align-items: center;
      }
    }

    /* Product Image */
    .product-img {
      width: 100%;
      max-width: 400px;
      height: auto;
      border-radius: 16px;
      object-fit: cover;
      transition: transform 0.4s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-img:hover {
      transform: scale(1.03);
    }

    /* Product Info */
    .product-info {
      flex: 1;
      padding: 10px;
    }

    .product-info h2 {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 20px;
      color: #34495e;
      animation: slideIn 0.5s ease-in-out;
    }

    .product-info p {
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 15px;
    }

    /* Buttons */
    form button {
      padding: 10px 20px;
      border: none;
      font-weight: 600;
      border-radius: 10px;
      transition: all 0.3s ease;
      margin-right: 10px;
    }

    .btn-success {
      background-color: #ff8fab;
      color: white;
    }

    .btn-success:hover {
      background-color: #ffb7c5;
      transform: translateY(-2px);
    }

    .btn-danger {
      background-color: #f8f9fa;
      color: #2c3e50;
      border: 1px solid #ddd;
    }

    .btn-danger:hover {
      background-color: #e9ecef;
      transform: translateY(-2px);
    }

    /* Animations */
    @keyframes fadeSlide {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideIn {
      0% {
        transform: translateX(-20px);
        opacity: 0;
      }

      100% {
        transform: translateX(0);
        opacity: 1;
      }
    }
  </style>


  <!-- <style>
    .product-container {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    border: 2px solid #ddd;
                    padding: 50px; 
                    border-radius: 10px;
                    box-shadow: 2px 2px 10px #8b008b;
                    max-width: 1000px; 
                    margin: auto; 
                    flex-direction: row-reverse; 
                }

                .product-img {
                    width: 600px; 
                    height: auto; 
                    border-radius: 20px;
                }

                .product-info {
                    flex: 1;
                    margin-right: 30px; 
                }
                </style> -->

</head>

<div class="container-scroller">
  <?php include 'partials/_navbar.html'; ?>
  <!-- partial -->
  <div class="container-fluid page-body-wrapper">
    <!-- partial:partials/_settings-panel.html -->
    <div class="theme-setting-wrapper">
      <div id="settings-trigger"><i class="ti-settings"></i></div>
      <div id="theme-settings" class="settings-panel">
        <i class="settings-close ti-close"></i>
        <p class="settings-heading">SIDEBAR SKINS</p>
        <div class="sidebar-bg-options selected" id="sidebar-light-theme">
          <div class="img-ss rounded-circle bg-light border mr-3"></div>Light
        </div>
        <div class="sidebar-bg-options" id="sidebar-dark-theme">
          <div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark
        </div>
        <p class="settings-heading mt-2">HEADER SKINS</p>
        <div class="color-tiles mx-0 px-4">
          <div class="tiles success"></div>
          <div class="tiles warning"></div>
          <div class="tiles danger"></div>
          <div class="tiles info"></div>
          <div class="tiles dark"></div>
          <div class="tiles default"></div>
        </div>
      </div>
    </div>
    <div id="right-sidebar" class="settings-panel">
      <!-- <i class="settings-close ti-close"></i>
        <ul class="nav nav-tabs border-top" id="setting-panel" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="todo-tab" data-toggle="tab" href="#todo-section" role="tab" aria-controls="todo-section" aria-expanded="true">TO DO LIST</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="chats-tab" data-toggle="tab" href="#chats-section" role="tab" aria-controls="chats-section">CHATS</a>
          </li>
        </ul> -->
      <div class="tab-content" id="setting-content">
        <div class="tab-pane fade show active scroll-wrapper" id="todo-section" role="tabpanel" aria-labelledby="todo-section">
          <!-- <div class="add-items d-flex px-3 mb-0">
              <form class="form w-100">
                <div class="form-group d-flex">
                  <input type="text" class="form-control todo-list-input" placeholder="Add To-do">
                  <button type="submit" class="add btn btn-primary todo-list-add-btn" id="add-task">Add</button>
                </div>
              </form>
            </div>
            <div class="list-wrapper px-3">
              <ul class="d-flex flex-column-reverse todo-list">
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Team review meeting at 3.00 PM
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Prepare for presentation
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Resolve all the low priority tickets due today
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Schedule meeting for next week
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Project review
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
              </ul>
            </div>
            <h4 class="px-3 text-muted mt-5 font-weight-light mb-0">Events</h4>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 11 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Creating component page build a js</p>
              <p class="text-gray mb-0">The total number of sessions</p>
            </div>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 7 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Meeting with Alisa</p>
              <p class="text-gray mb-0 ">Call Sarah Graves</p>
            </div> -->
        </div>
        <!-- To do section tab ends -->
        <div class="tab-pane fade" id="chats-section" role="tabpanel" aria-labelledby="chats-section">
          <div class="d-flex align-items-center justify-content-between border-bottom">
            <p class="settings-heading border-top-0 mb-3 pl-3 pt-0 border-bottom-0 pb-0">Friends</p>
            <small class="settings-heading border-top-0 mb-3 pt-0 border-bottom-0 pb-0 pr-3 font-weight-normal">See All</small>
          </div>
          <ul class="chat-list">
            <li class="list active">
              <div class="profile"><img src="images/faces/face1.jpg" alt="image"><span class="online"></span></div>
              <div class="info">
                <p>Thomas Douglas</p>
                <p>Available</p>
              </div>
              <small class="text-muted my-auto">19 min</small>
            </li>
            <li class="list">
              <div class="profile"><img src="images/faces/face2.jpg" alt="image"><span class="offline"></span></div>
              <div class="info">
                <div class="wrapper d-flex">
                  <p>Catherine</p>
                </div>
                <p>Away</p>
              </div>
              <div class="badge badge-success badge-pill my-auto mx-2">4</div>
              <small class="text-muted my-auto">23 min</small>
            </li>
            <li class="list">
              <div class="profile"><img src="images/faces/face3.jpg" alt="image"><span class="online"></span></div>
              <div class="info">
                <p>Daniel Russell</p>
                <p>Available</p>
              </div>
              <small class="text-muted my-auto">14 min</small>
            </li>
            <li class="list">
              <div class="profile"><img src="images/faces/face4.jpg" alt="image"><span class="offline"></span></div>
              <div class="info">
                <p>James Richardson</p>
                <p>Away</p>
              </div>
              <small class="text-muted my-auto">2 min</small>
            </li>
            <li class="list">
              <div class="profile"><img src="images/faces/face5.jpg" alt="image"><span class="online"></span></div>
              <div class="info">
                <p>Madeline Kennedy</p>
                <p>Available</p>
              </div>
              <small class="text-muted my-auto">5 min</small>
            </li>
            <li class="list">
              <div class="profile"><img src="images/faces/face6.jpg" alt="image"><span class="online"></span></div>
              <div class="info">
                <p>Sarah Graves</p>
                <p>Available</p>
              </div>
              <small class="text-muted my-auto">47 min</small>
            </li>
          </ul>
        </div>
        <!-- chat tab ends -->
      </div>
    </div>
    <!-- partial -->
    <?php include 'partials/_sidebar.html'; ?>
    <!-- Footer section -->
    <!-- <div class="footer">
        
      </div> -->



    <br><br>
    <hr>



    <div class="container my-5">
      <div class="product-container">
        <!-- Product Image -->
        <img src="<?= htmlspecialchars($product['product_img']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" class="product-img">

        <!-- Product Details -->
        <div class="product-info">
          <h2><?= htmlspecialchars($product['product_name']) ?></h2>
          <p><strong>Price:</strong> ₹<?= htmlspecialchars($product['product_price']) ?></p>
          <p><strong>Description:</strong> <?= htmlspecialchars($product['product_description']) ?></p>

          <!-- Fixed Add to Cart Button -->
          <form action="" method="POST">
            <button type="submit" name="add_to_cart" class="btn btn-success">Add to Cart</button>
            <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#buyModal">Buy</button> -->
            <button type="button" class="btn btn-danger" onclick="cancelProduct()">Cancel</button>
          </form>
        </div>
      </div>
    </div>


    <script>
      function cancelProduct() {
        let categoryId = "<?= isset($_GET['category_id']) ? $_GET['category_id'] : 0 ?>";
        if (categoryId > 0) {
          window.location.href = 'next.php?category_id=' + categoryId;
        } else {
          window.location.href = 'user_catagory.php'; // Fallback if category_id is missing
        }
      }
    </script>


    <!-- Modal for Buy Product -->

    <!-- <div class="modal fade" id="buyModal" tabindex="-1" aria-labelledby="buyModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="buyModalLabel">Buy Product</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="PayUMoney_form.php" method="POST">
                                
                              <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" id="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="mobile" class="form-label">Mobile No</label>
                                    <input type="text" name="mobile" id="mobile" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" required>
                                </div>
    
                                <input type="hidden" name="product_img" value="<?= $product['product_img'] ?>">
                                <p>Total Price: <span id="totalPrice"> ₹<?= $product['product_price'] ?></span></p>
                                <input type="hidden" name="product_price" value="<?= $product['product_price'] ?>" id="productPrice">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" >Confirm and Pay</button>            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.getElementById('quantity').addEventListener('input', function () {
                    var quantity = this.value;
                    var productPrice = <?= $product['product_price'] ?>;
                    var totalPrice = quantity * productPrice;
                    document.getElementById('totalPrice').textContent = totalPrice.toFixed(2);
                    document.getElementById('productPrice').value = totalPrice.toFixed(2);
                });

                function cancelProduct() {
                    alert("Product is cancelled.");
                }
            </script>  -->


    <!-- Bootstrap CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>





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
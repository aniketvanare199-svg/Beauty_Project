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
$email = $_SESSION['email'];
$mobile = isset($_SESSION['mobile']) ? $_SESSION['mobile'] : "Not set"; // ✅ Set mobile properly
// $mobile = $_SESSION['mobile'];
// $product_id = $_SESSION['product_id'];
// Get the selected product ID
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
$total_price = 0; // Initialize total price variable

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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Global styling */
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #fdfbfb, #ebedee);
      color: #2c3e50;
      margin: 0;
      padding: 0;
    }

    /* Container styling */
    .container {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 25px 40px rgba(0, 0, 0, 0.1);
      animation: fadeSlideIn 0.6s ease;
      margin-top: 60px;
    }

    /* Table header */
    h4 {
      text-transform: uppercase;
      font-weight: 700;
      color: #2d3436;
      margin-bottom: 30px;
      animation: slideFadeIn 0.6s ease-in-out;
    }

    /* Table styles */
    .table {
      background-color: #f8f9fa;
      border-radius: 12px;
      overflow: hidden;
      font-size: 15px;
    }

    .table thead {
      background: linear-gradient(to right, #ff8fab, #ffb7c5);
      color: #fff;
    }

    .table th,
    .table td {
      text-align: center;
      vertical-align: middle;
      padding: 14px 16px;
      transition: background-color 0.3s ease;
    }

    .table tbody tr:hover {
      background-color: #f0f9ff;
      transform: scale(1.01);
      transition: all 0.2s ease-in-out;
    }

    /* Product image */
    .table img {
      border-radius: 10px;
      transition: transform 0.3s ease;
    }

    .table img:hover {
      transform: scale(1.1);
    }

    /* Buttons */
    .btn {
      padding: 10px 20px;
      font-size: 14px;
      border-radius: 8px;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-danger:hover {
      background-color: #e74c3c;
      transform: scale(1.05);
    }

    .btn-primary:hover {
      background-color: #2980b9;
      transform: scale(1.05);
    }

    /* Animations */
    @keyframes fadeSlideIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideFadeIn {
      0% {
        opacity: 0;
        transform: translateY(-20px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive */
    @media (max-width: 768px) {

      .table th,
      .table td {
        font-size: 13px;
        padding: 10px;
      }

      .btn {
        font-size: 12px;
        padding: 8px 16px;
      }

      .table img {
        width: 70px;
        height: 70px;
      }
    }
  </style>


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

    <div class="container mt-5">

      <h4 class="mb-4 text-center">Product</h4>
      <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover mx-auto" style="width: 100%; max-width: 1200px;">
          <thead class="thead-dark">
            <tr>
              <th>Product_id</th>
              <th>Product Image</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php

            $sql = "SELECT cart_id, product_id, product_img, quantity, product_price FROM user_cart WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $product_total = $row['product_price'] * $row['quantity']; // Calculate total price for this product
                $total_price += $product_total; // Add to total price

                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['product_id']) . "</td>"; // Display product_id       
                echo "<td><img src='" . htmlspecialchars($row['product_img']) . "' width='100' height='100' class='img-fluid' alt='Product Image' /></td>"; // Display product image
                echo "<td>
                        <div class='d-flex align-items-center justify-content-center'>
                          <a href='update_cart_quantity.php?cart_id=" . $row['cart_id'] . "&action=decrease' class='btn btn-sm btn-outline-secondary px-2 py-1'>-</a>
                          <span class='mx-3 font-weight-bold'>" . htmlspecialchars($row['quantity']) . "</span>
                          <a href='update_cart_quantity.php?cart_id=" . $row['cart_id'] . "&action=increase' class='btn btn-sm btn-outline-secondary px-2 py-1'>+</a>
                        </div>
                      </td>"; // Display quantity with +/- buttons
                echo "<td>₹" . number_format($product_total, 2) . "</td>"; // Display product price (formatted)
                echo "<td>
                      
                      <a href='remove_from_cart.php?cart_id=" . $row['cart_id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to remove this item?\")'>Remove</a>
                    </td>"; // Action buttons
                echo "</tr>";
              }

              // ✅ Display total price row
              // <a href='buy_product.php?cart_id=" . $row['cart_id'] . "' class='btn btn-success'>Buy</a>
              echo "<tr>
                  <td colspan='3' class='text-right font-weight-bold'>Total Price:</td>
                  <td colspan='2' class='font-weight-bold'>₹" . number_format($total_price, 2) . "</td>
                </tr>";

              // ✅ Checkout button (visible only if cart is not empty)
              echo "<tr>
                  <td colspan='5' class='text-center'>
                      <a href='checkout.php' class='btn btn-primary btn-lg'>Proceed to Checkout</a>
                  </td>
                </tr>";
            } else {
              echo "<tr><td colspan='5' class='text-center'>No items in the cart.</td></tr>";
            }



            //     if ($result->num_rows > 0) {
            //         while ($row = $result->fetch_assoc()) {
            //             echo "<tr>";
            //             echo "<td>" . htmlspecialchars($row['product_id']) . "</td>";  // Display product_id       
            //             echo "<td><img src='" . htmlspecialchars($row['product_img']) . "' width='100' height='100' class='img-fluid' alt='Product Image' /></td>"; // Display product image
            //             echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";  // Display quantity
            //             echo "<td>" . htmlspecialchars($row['added_at']) . "</td>"; // Display added_at timestamp
            //             echo "<td>
            //                     <a href='buy_product.php?cart_id=" . $row['cart_id'] . "' class='btn btn-success'>Buy</a>
            //                     <a href='remove_from_cart.php?cart_id=" . $row['cart_id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to remove this item?\")'>Remove</a>
            //                   </td>"; // Action buttons
            //             echo "</tr>";
            //         }
            //     } else {
            //         echo "<tr><td colspan='4' class='text-center'>No items in the cart.</td></tr>";
            //     }
            ?>
          </tbody>
        </table>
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
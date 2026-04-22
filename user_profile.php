<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$user_sql = "SELECT * FROM users WHERE user_id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();

// Fetch summary stats
$stats_sql = "SELECT COUNT(*) as total_orders, SUM(product_price) as total_spent FROM customer_bill WHERE user_id = ? AND payment_status = 'Completed'";
$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $user_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats_data = $stats_result->fetch_assoc();

// Fetch purchase history
$orders_sql = "SELECT * FROM customer_bill WHERE user_id = ? ORDER BY created_at DESC";
$orders_stmt = $conn->prepare($orders_sql);
$orders_stmt->bind_param("i", $user_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Veloura | My Profile</title>
    <link rel="stylesheet" href="vendors/feather/feather.css">
    <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="css/vertical-layout-light/style.css">
    <link rel="shortcut icon" href="images/favicon.png" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf2f5;
        }

        .profile-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 143, 171, 0.1);
            background: #fff;
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, #ff8fab 0%, #ffb7c5 100%);
            padding: 40px;
            color: white;
            text-align: center;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 15px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
        }

        .profile-avatar i {
            font-size: 60px;
            color: #ff8fab;
        }

        .stat-box {
            background: #fff5f7;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }

        .stat-box:hover {
            transform: translateY(-5px);
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #ff8fab;
        }

        .stat-label {
            font-size: 13px;
            color: #707070;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table thead th {
            background-color: #ff8fab;
            color: white;
            border: none;
            text-transform: uppercase;
            font-size: 12px;
        }

        .badge-status {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 11px;
        }

        .info-label {
            color: #ff8fab;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #303030;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .logout-btn {
            background: #303030;
            color: white;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: background 0.3s;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #000;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <?php include 'partials/_navbar.html'; ?>
        <div class="container-fluid page-body-wrapper">
            <?php include 'partials/_sidebar.html'; ?>
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-md-12 grid-margin">
                            <h3 class="font-weight-bold text-dark">My Account</h3>
                            <p class="text-muted">Manage your profile and view your order history.</p>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Profile Overview -->
                        <div class="col-lg-4 grid-margin stretch-card">
                            <div class="card profile-card">
                                <div class="profile-header">
                                    <div class="profile-avatar">
                                        <i class="ti-user"></i>
                                    </div>
                                    <h4 class="mb-0 font-weight-bold"><?php echo htmlspecialchars($user_data['name']); ?></h4>
                                    <p class="mb-0 opacity-75">Customer Profile</p>
                                </div>
                                <div class="card-body">
                                    <div class="info-label">Email Address</div>
                                    <div class="info-value"><?php echo htmlspecialchars($user_data['email']); ?></div>

                                    <div class="info-label">Mobile Number</div>
                                    <div class="info-value"><?php echo htmlspecialchars($user_data['mobile']); ?></div>

                                    <div class="info-label">Gender</div>
                                    <div class="info-value"><?php echo htmlspecialchars($user_data['gender']); ?></div>

                                    <div class="info-label">Address</div>
                                    <div class="info-value"><?php echo nl2br(htmlspecialchars($user_data['address'])); ?></div>

                                    <div class="text-center mt-4">
                                        <a href="user_logout.php" class="logout-btn">Log Out</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stats and History -->
                        <div class="col-lg-8 grid-margin stretch-card">
                            <div class="w-100">
                                <!-- Stats -->
                                <div class="row mb-4">
                                    <div class="col-sm-6">
                                        <div class="stat-box shadow-sm">
                                            <div class="stat-value"><?php echo $stats_data['total_orders']; ?></div>
                                            <div class="stat-label">Total Successful Orders</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="stat-box shadow-sm">
                                            <div class="stat-value">₹<?php echo number_format($stats_data['total_spent'] ?? 0, 2); ?></div>
                                            <div class="stat-label">Total Amount Spent</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- History Table -->
                                <div class="card shadow-sm border-0" style="border-radius: 20px;">
                                    <div class="card-body">
                                        <h5 class="card-title text-dark mb-4">Purchase History</h5>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Invoice</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                        <th>Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if ($orders_result->num_rows > 0): ?>
                                                        <?php while ($order = $orders_result->fetch_assoc()): ?>
                                                            <tr>
                                                                <td class="font-weight-bold">#<?php echo htmlspecialchars($order['invoice_id']); ?></td>
                                                                <td class="text-dark font-weight-bold">₹<?php echo number_format($order['product_price'], 2); ?></td>
                                                                <td>
                                                                    <span class="badge-status <?php echo ($order['payment_status'] == 'Completed') ? 'bg-success text-white' : 'bg-danger text-white'; ?>">
                                                                        <?php echo htmlspecialchars($order['payment_status']); ?>
                                                                    </span>
                                                                </td>
                                                                <td class="text-muted"><?php echo date("d M Y", strtotime($order['created_at'])); ?></td>
                                                            </tr>
                                                        <?php endwhile; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center py-4 text-muted">No orders found yet. <a href="all_Product.php" class="text-primary">Start Shopping!</a></td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendors/js/vendor.bundle.base.js"></script>
    <script src="js/off-canvas.js"></script>
    <script src="js/hoverable-collapse.js"></script>
    <script src="js/template.js"></script>
</body>

</html>
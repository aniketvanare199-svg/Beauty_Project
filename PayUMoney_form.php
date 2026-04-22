<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in.");
}

$MERCHANT_KEY = "4rSUUA";
$SALT = "UOssuafMZyn3LqkKnCwKyGBLG94uY6kj";
$PAYU_BASE_URL = "https://secure.payu.in/_payment";

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$mobile = $_SESSION['mobile'];

// Construct dynamic base URL for redirection
$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];
$directory = str_replace(basename($uri), '', $uri);
$base_url = $protocol . $host . $directory;

$surl = $base_url . "success.php";
$furl = $base_url . "failure.php";

// Fetch total price and items from the user's cart
$sql = "SELECT SUM(product_price * quantity) AS total_price, GROUP_CONCAT(product_id SEPARATOR ',') AS product_names FROM user_cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Database error: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row || floatval($row['total_price']) <= 0) {
    die("Error: Cart is empty or invalid. Please add products and try again.");
}

$product_price = floatval($row['total_price']);
$product_name = "Cart Order ID" . time();

$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);

$posted = array(
    'key' => $MERCHANT_KEY,
    'txnid' => $txnid,
    'amount' => number_format($product_price, 2, '.', ''),
    'firstname' => $name,
    'email' => $email,
    'phone' => $mobile,
    'productinfo' => $product_name,
    'udf1' => $user_id,
    'surl' => $surl,
    'furl' => $furl,
    'service_provider' => 'payu_paisa',
);

$hashSequence = $MERCHANT_KEY . '|' . $txnid . '|' . $posted['amount'] . '|' . $product_name . '|' . $name . '|' . $email . '|' . $user_id . '||||||||||' . $SALT;
$hash = strtolower(hash('sha512', $hashSequence));
$action = $PAYU_BASE_URL;
?>
<html>

<head>
    <script>
        function submitPayuForm() {
            document.forms.payuForm.submit();
        }
    </script>
</head>

<body onload="submitPayuForm()">
    <form action="<?php echo $action; ?>" method="post" name="payuForm">
        <input type="hidden" name="key" value="<?php echo $MERCHANT_KEY ?>" />
        <input type="hidden" name="hash" value="<?php echo $hash ?>" />
        <input type="hidden" name="txnid" value="<?php echo $txnid ?>" />
        <input type="hidden" name="amount" value="<?php echo number_format($product_price, 2, '.', '') ?>" />
        <input type="hidden" name="firstname" value="<?php echo $name ?>" />
        <input type="hidden" name="email" value="<?php echo $email ?>" />
        <input type="hidden" name="phone" value="<?php echo $mobile ?>" />
        <input type="hidden" name="productinfo" value="<?php echo $product_name ?>" />
        <input type="hidden" name="udf1" value="<?php echo $user_id ?>" />
        <input type="hidden" name="surl" value="<?php echo $surl; ?>" />
        <input type="hidden" name="furl" value="<?php echo $furl; ?>" />
        <input type="hidden" name="service_provider" value="payu_paisa" />
        <input type="submit" value="Proceed to Pay" />
    </form>
</body>

</html>
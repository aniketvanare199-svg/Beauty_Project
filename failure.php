<?php
$status = $_POST["status"];
$firstname = $_POST["firstname"];
$amount = $_POST["amount"];
$txnid = $_POST["txnid"];

$posted_hash = $_POST["hash"];
$key = $_POST["key"];
$productinfo = $_POST["productinfo"];
$email = $_POST["email"];
$salt = "UOssuafMZyn3LqkKnCwKyGBLG94uY6kj";

// Ensure this matches PayU's response hash sequence
$udf1 = $_POST["udf1"] ?? "";
if (isset($_POST["additionalCharges"])) {
    $additionalCharges = $_POST["additionalCharges"];
    $retHashSeq = $additionalCharges . '|' . $salt . '|' . $status . '||||||||||' . $udf1 . '|' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;
} else {
    $retHashSeq = $salt . '|' . $status . '||||||||||' . $udf1 . '|' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;
}
$hash = strtolower(hash("sha512", $retHashSeq));

if ($hash != $posted_hash) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Payment Failed</title>
        <style>
            body {
                font-family: "Poppins", sans-serif;
                background: linear-gradient(135deg, #fff5f8, #ffe4e8);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }

            .container {
                background: white;
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                text-align: center;
                max-width: 500px;
                width: 90%;
            }

            .error-icon {
                font-size: 60px;
                color: #dc3545;
                margin-bottom: 20px;
            }

            h3 {
                color: #dc3545;
                margin-bottom: 10px;
            }

            p {
                color: #707070;
                line-height: 1.6;
            }

            .btn {
                display: inline-block;
                margin-top: 25px;
                padding: 12px 30px;
                background-color: #ff8fab;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
                transition: 0.3s;
            }

            .btn:hover {
                background-color: #ffb7c5;
                transform: translateY(-2px);
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="error-icon">✘</div>
            <h3>Payment Failed</h3>
            <p>Your order status is <b><?php echo htmlspecialchars($status); ?></b>.</p>
            <p>Transaction ID: <b><?php echo htmlspecialchars($txnid); ?></b></p>
            <p>Unfortunately, your payment could not be processed. Please try again or contact support.</p>
            <a href="user_cart.php" class="btn">Return to Cart</a>
        </div>
    </body>

    </html>
<?php
} else {
    echo "<h3>Your order status is " . $status . ".</h3>";
    echo "<h4>Your transaction id for this transaction is " . $txnid . ". You may try making the payment by clicking the link below.</h4>";
}
?>
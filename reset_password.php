<?php
session_start();
include("connection.php");

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$msg = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password']; // store as plain number (not hashed)

    $sql = "UPDATE users SET password='$new_password' WHERE email='$email'";
    if ($conn->query($sql)) {
        $success = true;
        session_destroy();
    } else {
        $msg = "Something went wrong. Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: linear-gradient(to right, #43cea2, #185a9d);
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .reset-box {
      background: #fff;
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      text-align: center;
      max-width: 400px;
      animation: slideIn 1s ease-out;
    }
    @keyframes slideIn {
      from {opacity: 0; transform: translateX(100px);}
      to {opacity: 1; transform: translateX(0);}
    }
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 20px 0;
      border: 1px solid #ccc;
      border-radius: 10px;
    }
    button {
      background: #185a9d;
      color: #fff;
      border: none;
      padding: 12px 25px;
      border-radius: 10px;
      cursor: pointer;
    }
    button:hover {
      background: #43cea2;
    }
    h2 {
      color: #185a9d;
    }
    .msg {
      color: red;
    }
  </style>
</head>
<body>
  <div class="reset-box">
    <h2>Set New Password</h2>
    <form method="post" action="">
      <input type="password" name="new_password" placeholder="Enter new numeric password" pattern="\d+" title="Only numbers allowed" required>
      <button type="submit">Reset Password</button>
    </form>
    <div class="msg"><?= $msg ?></div>
  </div>

  <?php if ($success): ?>
    <script>
      Swal.fire({
        title: 'Success!',
        text: 'Password changed successfully!',
        icon: 'success',
        confirmButtonText: 'OK'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = 'user_login.php';
        }
      });
    </script>
  <?php endif; ?>
</body>
</html>

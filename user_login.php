<?php
session_start();
include("connection.php"); // Connect to the Veloura database

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Retrieve and sanitize form inputs
  $email = $conn->real_escape_string($_POST['email']);
  $password = $conn->real_escape_string($_POST['password']); // Directly retrieve the password

  // Prepare and execute the query
  $stmt = $conn->prepare("SELECT user_id, name, password FROM users WHERE email = ?");
  if ($stmt) {
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if a user with the provided email exists
    if ($stmt->num_rows === 1) {
      // Bind the result variables
      $stmt->bind_result($user_id, $name, $stored_password);
      $stmt->fetch();

      // Compare the plain text password with the stored password
      if ($password === $stored_password) {
        // Password is correct; set session variables and redirect
        $_SESSION['user_id'] = $user_id;
        echo $user_id;
        $_SESSION['name'] = $name;
        echo $name;
        $_SESSION['email'] = $email;
        echo $email;
        $_SESSION['mobile'] = $row['mobile'] ?? "Not set"; // ✅ Set mobile
        // $_SESSION['mobile'] = $mobile;
        // echo $mobile;
        // $_SESSION['product_id'] = $product_id;
        // echo $product_id;


        // Display success message and redirect
        echo "<script>
                        alert('Login successful. Welcome, $name!');
                        window.location.href = 'user_dash.php';
                      </script>";
      } else {
        // Invalid password
        echo "<script>
                        alert('Invalid email or password.');
                        window.history.back();
                      </script>";
      }
    } else {
      // No user found with the provided email
      echo "<script>
                    alert('Invalid email or password.');
                    window.history.back();
                  </script>";
    }

    // Close the statement
    $stmt->close();
  } else {
    // Error preparing statement
    $error = htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
    echo "<script>
                alert('Error preparing statement: $error');
                window.history.back();
              </script>";
  }
}

// Close the connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura | Login</title>

  <style>
    body,
    html {
      height: 100%;
      margin: 0;
      font-family: Arial, sans-serif;
      background: url('bg.jpeg') no-repeat center center fixed;
      background-size: cover;
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .combined-box {
      display: flex;
      background-color: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      max-width: 800px;
      width: 100%;
    }

    .login-section {
      text-align: center;
      width: 50%;
      padding-right: 20px;
    }

    .login-section img {
      width: 100px;
      height: 100px;
    }

    .login-section h4 {
      margin-bottom: 20px;
      color: #333;
    }

    .form-outline {
      margin-bottom: 15px;
      text-align: left;
    }

    .form-control {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }

    .form-label {
      font-size: 14px;
      color: #555;
    }

    .button {
      width: 100%;
      padding: 10px;
      background-color: #ff8fab;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      margin-bottom: 10px;
    }

    .button:hover {
      background-color: #ffb7c5;
    }

    .text-muted {
      font-size: 14px;
      color: #777;
      text-decoration: none;
    }

    .text-muted:hover {
      color: #2210bc;
    }

    .right-section {
      background: linear-gradient(to right, #ffb7c5, #ff8fab);
      padding: 40px;
      border-radius: 10px;
      color: white;
      width: 50%;
    }

    .error-message,
    .success-message {
      text-align: center;
      margin-top: 15px;
      font-size: 16px;
    }

    .error-message {
      color: red;
    }

    .success-message {
      color: green;
    }
  </style>
</head>

<body style="background-image: url('https://images.pexels.com/photos/3373739/pexels-photo-3373739.jpeg?auto=compress&cs=tinysrgb&w=1920'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 100vh; margin: 0;">
  <div class="container">
    <div class="combined-box">
      <div class="login-section">
        <i class="fa fa-magic" style="color: #ff8fab; font-size: 50px; margin-bottom: 15px;"></i>
        <h4 style="font-weight: 700; color: #ff8fab; text-transform: uppercase;">Veloura</h4>
        <p style="color: #707070; font-size: 14px;">Elevate Your Essence</p>
      </div>
      <form id="loginForm" method="POST" action="">
        <p>Login</p>

        <div class="form-outline">
          <label class="form-label" for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Email address" required />
        </div>

        <div class="form-outline">
          <label class="form-label" for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required />
        </div>

        <div class="text-center">
          <button class="button" type="submit">Sign In</button>
          <p class="forgot-pass">
            <a class="text-muted" href="forgot_password.php">Forgot password?</a>
          </p>
          <p class="forgot-pass">
            <a class="text-muted" href="reg_user.php">Register ?</a>
          </p>
        </div>
      </form>

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = isset($_POST['username']) ? htmlspecialchars(trim($_POST['username'])) : '';
        $password = isset($_POST['password']) ? htmlspecialchars(trim($_POST['password'])) : '';

        if ($username === 'admin' && $password === 'admin') {
          echo "<p class='success-message'>Login successful. Welcome, Admin!</p>";
        } else {
          echo "<p class='error-message'>Invalid username or password.</p>";
        }
      }
      ?>
    </div>

    <div class="right-section d-flex align-items-center justify-content-center" style="padding: 0; overflow: hidden;">
      <img src="https://images.pexels.com/photos/3738339/pexels-photo-3738339.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Beauty Image" style="width: 100%; height: 100%; object-fit: cover;">
    </div>
  </div>
  </div>
</body>

</html>
<?php
// Start the session
session_start();

// Database credentials
include("connection.php"); // Connect to the 'hr_management' database



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Retrieve and sanitize form inputs
  // Retrieve and sanitize form inputs
  $name = $conn->real_escape_string($_POST['name']);
  $mobile = $conn->real_escape_string($_POST['mobile']);
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password']; // Store plaintext password
  $address = $conn->real_escape_string($_POST['address']);
  $gender = $conn->real_escape_string($_POST['gender']);


  // Prepare and bind
  $stmt = $conn->prepare("INSERT INTO users (name, mobile, email, password, address, gender) VALUES (?, ?, ?, ?, ?, ?)");
  if ($stmt) {
    $stmt->bind_param("ssssss", $name, $mobile, $email, $password, $address, $gender);

    // Execute the statement
    if ($stmt->execute()) {
      // Success: Display a JavaScript alert and redirect to a success page
      echo "<script>
                    alert('Account created successfully.');
                    window.location.href = 'user_login.php'; // Redirect to a success page
                  </script>";
    } else {
      // Failure: Display a JavaScript alert with the error message
      $error = htmlspecialchars($stmt->error, ENT_QUOTES, 'UTF-8');
      echo "<script>
                    alert('Error: $error');
                    window.history.back(); // Redirect back to the form page
                  </script>";
    }

    // Close the statement
    $stmt->close();
  } else {
    // Error preparing statement
    $error = htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
    echo "<script>
                alert('Error preparing statement: $error');
                window.history.back(); // Redirect back to the form page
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
  <title>Register</title>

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
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      max-width: 800px;
      width: 100%;
      height: 80%;

    }

    .login-section {
      text-align: center;
      width: 50%;
      padding-right: 32px;
    }

    .login-section img {
      width: 70px;
      height: 55px;
    }

    .login-section h4 {
      margin-bottom: 10px;
      color: #333;
      text-align: center;
      margin-top: 5px;
    }

    .b {
      margin: 20px 0;
      border-bottom: 1px solid #ccc;
    }

    .form-outline {
      margin-bottom: 15px;
      text-align: left;
      margin-top: 1px;
    }

    .form-control {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
      margin-top: 5px;
    }

    .form-label {
      font-size: 14px;
      color: #555;
      margin-top: 2px;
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
      transition: background-color 0.3s ease;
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

    .btn {
      padding: 10px;
      width: 100%;
      background-color: #f7f7f7;
      color: #ff8fab;
      border: 1px solid #ff8fab;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .btn:hover {
      background-color: #ff8fab;
      color: white;
    }

    .a {
      margin-top: 5px;
    }

    .right-section {
      background: linear-gradient(to right, #ffb7c5, #ff8fab);
      padding: 40px;
      border-radius: 10px;
      color: white;
      width: 50%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .right-section h4 {
      color: #ece8e6;
    }

    .right-section img {
      max-width: 100%;
      height: auto;
      border-radius: 5px;
      margin-bottom: 5px;
    }
  </style>
</head>

<body style="background-image: url('https://images.pexels.com/photos/3373739/pexels-photo-3373739.jpeg?auto=compress&cs=tinysrgb&w=1920'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 100vh; margin: 0;">

  <!-- Container to center content -->
  <div class="container">
    <div class="combined-box">

      <!-- Login Section -->
      <div class="login-section">
        <i class="fa fa-magic" style="color: #ff8fab; font-size: 40px; margin-bottom: 10px;"></i>
        <h4 style="font-weight: 700; color: #ff8fab; text-transform: uppercase;">Veloura</h4>
        <p style="color: #707070; font-size: 14px;">Elevated Beauty</p>
      </div>

      <form id="signUpForm" method="POST" action="">
        <p>Registration</p>

        <div class="form-outline">
          <label class="form-label" for="name">Name</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required />
        </div>

        <div class="form-outline">
          <label class="form-label" for="mobile">Mobile No</label>
          <input type="number" id="mobile" name="mobile" class="form-control" placeholder="Enter your mobile number" required />
        </div>

        <div class="form-outline">
          <label class="form-label" for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Email address" required />
        </div>

        <div class="form-outline">
          <label class="form-label" for="password">Password</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required />
        </div>

        <div class="form-outline">
          <label class="form-label" for="address">Address</label>
          <input type="text" id="address" name="address" class="form-control" placeholder="Enter your address" required />
        </div>

        <div class="form-outline">
          <label class="form-label" for="gender">Gender</label>
          <select id="gender" name="gender" class="form-control" required>
            <option value="" disabled selected>Select your gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
        </div>

        <div class="text-center">
          <button class="button" type="submit">Sign Up</button>
        </div>

        <div class="a">
          You have an account? <a href="user_login.php">Login</a>
        </div>
      </form>

    </div>

    <!-- Right Section with Image -->
    <div class="right-section d-flex align-items-center justify-content-center" style="padding: 0; overflow: hidden;">
      <img src="https://images.pexels.com/photos/3738339/pexels-photo-3738339.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Beauty Image" style="width: 100%; height: 100%; object-fit: cover;">
    </div>

  </div>
  </div>

</body>

</html>
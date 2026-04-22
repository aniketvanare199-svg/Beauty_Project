<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veloura | Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* background: linear-gradient(45deg, #6a11cb, #2575fc); */
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0px 8px 16px #c71585;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-custom {
            background-color: #fa8072;
            /* background-color: #6a11cb; */
            color: white;
            border-radius: 10px;
        }

        .btn-custom:hover {
            background-color: #da70d6;
            /* background-color: #2575fc; */
        }

        .text-center {
            color: #191970;
            /* color: #6a11cb; */
        }
    </style>
</head>

<body style="background-image: url('img/admin.webp'); background-size: cover; background-position: center; background-repeat: no-repeat; height: 100vh; margin: 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Admin Login</h3>
                        <form action="dash.php" method="post" onsubmit="return validateForm()">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" class="btn btn-custom w-100">Login</button>
                        </form>
                        <p class="text-center mt-3">Only authorized access is allowed.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function validateForm() {
            const username = document.getElementById("username").value;
            const password = document.getElementById("password").value;

            if (username === "admin" && password === "admin") {
                return true;
            } else {
                alert("Invalid username or password!");
                return false;
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
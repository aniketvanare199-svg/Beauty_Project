<?php
// Include database connection
include('connection.php');

// Check if the category ID is provided in the query string
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $categoryId = $_GET['id'];

    // Fetch the category details from the database
    $sql = "SELECT * FROM category WHERE category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $category = $result->fetch_assoc();
    } else {
        echo "Category not found.";
        exit;
    }
} else {
    echo "Invalid category ID.";
    exit;
}

// Handle form submission to update the category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryName = $_POST['categoryName'];
    $categoryId = $_POST['categoryId'];
    $categoryImage = $_FILES['categoryImage']['name'];

    if (!empty($categoryImage)) {
        // New image uploaded
        $targetDir = "img/";
        $targetFile = $targetDir . basename($categoryImage);

        if (move_uploaded_file($_FILES["categoryImage"]["tmp_name"], $targetFile)) {
            // Update query with new image
            $sql = "UPDATE category SET category_name = ?, category_image = ? WHERE category_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $categoryName, $targetFile, $categoryId);
        } else {
            echo "Error uploading the file.";
            exit;
        }
    } else {
        // No new image uploaded; retain the current image
        $sql = "UPDATE category SET category_name = ? WHERE category_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $categoryName, $categoryId);
    }

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Category updated successfully'); window.location.href='Category.php';</script>";
        exit;
    } else {
        echo "Error updating category: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            background: linear-gradient(to right, #d4fc79, #96e6a1);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .form-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
            padding: 40px 30px;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .form-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .form-title {
            color: #2c3e50;
            font-size: 28px;
            font-weight: bold;
            animation: fadeInDown 1s ease;
        }

        .form-label {
            font-weight: 600;
            color: #2f4f4f;
        }

        input[type="text"],
        input[type="file"] {
            border-radius: 8px;
            border: 1px solid #ced4da;
            transition: all 0.3s ease-in-out;
        }

        input[type="text"]:focus,
        input[type="file"]:focus {
            border-color: #5cb85c;
            box-shadow: 0 0 8px rgba(92, 184, 92, 0.5);
            outline: none;
        }

        .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #218838;
            border-color: #1e7e34;
            transform: scale(1.05);
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
            transform: scale(1.05);
        }

        img.img-thumbnail {
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        img.img-thumbnail:hover {
            transform: scale(1.1);
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
<div class="container mt-5 animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-md-6 form-container">
            <h1 class="mb-4 form-title text-center">Edit Category</h1>

            <!-- Edit Category Form -->
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="categoryId" value="<?= htmlspecialchars($category['category_id']) ?>">

                <div class="mb-3">
                    <label for="categoryName" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="categoryName" name="categoryName"
                           value="<?= htmlspecialchars($category['category_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="currentImage" class="form-label">Current Image</label><br>
                    <img src="<?= htmlspecialchars($category['category_image']) ?>" alt="Category Image" class="img-thumbnail" width="150">
                </div>

                <div class="mb-3">
                    <label for="categoryImage" class="form-label">Upload New Image (Optional)</label>
                    <input type="file" class="form-control" id="categoryImage" name="categoryImage">
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Update Category</button>
                    <button type="button" class="btn btn-secondary" onclick="confirmCancel()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function confirmCancel() {
        if (confirm("Are you sure you want to cancel?")) {
            window.location.href = "Category.php";
        }
    }
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

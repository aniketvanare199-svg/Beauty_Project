<?php
// Include database connection
include 'connection.php';

// Check if category ID is set
if (isset($_GET['id'])) {
    $category_id = $_GET['id'];

    // Correct SQL query with 'category_id'
    $sql = "DELETE FROM category WHERE category_id = ?";

    // Prepare the statement
    $stmt = $conn->prepare($sql);

    // Check if the statement was prepared correctly
    if ($stmt === false) {
        die("Error in SQL query: " . $conn->error);
    }

    // Bind the parameter
    $stmt->bind_param("i", $category_id);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>
                alert('Category deleted successfully!');
                window.location.href='category.php';
              </script>";
    } else {
        echo "<script>
                alert('Error deleting category!');
                window.location.href='category.php';
              </script>";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
} else {
    echo "<script>
            alert('Invalid request!');
            window.location.href='category.php';
          </script>";
}
?>





<!-- <?php
include 'connection.php';


if (isset($_GET['id'])) {
    $category_id = $_GET['id'];

   
    $sql = "DELETE FROM category WHERE category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Category deleted successfully!');
                window.location.href='category.php';
              </script>";
    } else {
        echo "<script>
                alert('Error deleting category!');
                window.location.href='category.php';
              </script>";
    }
    $stmt->close();
    $conn->close();
} else {
    echo "<script>
            alert('Invalid request!');
            window.location.href='category.php';
          </script>";
}
?> -->


<!-- Delete Button -->
<a href="javascript:void(0);" onclick="confirmDelete(<?= $category['id'] ?>)" class="btn btn-danger">Delete</a>

<script>
function confirmDelete(categoryId) {
    if (confirm("Are you sure you want to delete this category?")) {
        window.location.href = "delete_category.php?id=" + categoryId;
    }
}
</script>


<?php
require('session.php');
confirm_logged_in();  // Ensure the user is logged in

// Include database connection
require 'db_connection.php';

// Handle returning a borrowed product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $borrow_id = intval($_POST['borrow_id']);
    
    // Step 1: Get the product id from the borrowed_product table
    $query = "SELECT product_id FROM borrowed_product WHERE borrow_id = ? AND status = 'Borrowed'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $borrow_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $borrow_record = $result->fetch_assoc();

    if (!$borrow_record) {
        echo "No borrowed product found or already returned.";
    } else {
        $product_id = $borrow_record['product_id'];

        // Step 2: Update the product quantity
        $update_query = "UPDATE product SET quantity = quantity + 1 WHERE product_id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("i", $product_id);
        $update_stmt->execute();

        // Step 3: Mark the product as returned in the borrowed_product table
        $return_query = "UPDATE borrowed_product SET return_date = NOW(), status = 'Returned' WHERE borrow_id = ?";
        $return_stmt = $conn->prepare($return_query);
        $return_stmt->bind_param("i", $borrow_id);
        $return_stmt->execute();

        // Step 4: Provide a success message
        echo "Product returned successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Product</title>
</head>
<body>
    <h1>Return a Product</h1>
    <form method="POST" action="return_product.php">
        <label for="borrow_id">Enter Borrow ID:</label>
        <input type="number" id="borrow_id" name="borrow_id" required>
        <button type="submit">Return Product</button>
    </form>
</body>
</html>

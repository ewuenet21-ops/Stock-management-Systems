<?php
require('session.php');
confirm_logged_in();  // Ensure the user is logged in

// Include database connection
require 'db_connection.php';

// Handle the borrowing of a product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $employee_id = $_SESSION['employee_id'];  // Assuming employee_id is stored in session

    // Step 1: Check if the product exists and is available in stock
    $query = "SELECT quantity FROM product WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo "Product not found.";
    } elseif ($product['quantity'] <= 0) {
        echo "Product is not available.";
    } else {
        // Step 2: Reduce the product quantity in the inventory
        $update_query = "UPDATE product SET quantity = quantity - 1 WHERE product_id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("i", $product_id);
        $update_stmt->execute();

        // Step 3: Insert a new borrow record into the borrowed_product table
        $borrow_query = "INSERT INTO borrowed_product (product_id, employee_id, borrow_date, status) VALUES (?, ?, NOW(), 'Borrowed')";
        $borrow_stmt = $conn->prepare($borrow_query);
        $borrow_stmt->bind_param("ii", $product_id, $employee_id);
        $borrow_stmt->execute();

        // Step 4: Provide a success message
        echo "Product borrowed successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Product</title>
</head>
<body>
    <h1>Borrow a Product</h1>
    <form method="POST" action="borrow_product.php">
        <label for="product_id">Enter Product ID:</label>
        <input type="number" id="product_id" name="product_id" required>
        <button type="submit">Borrow Product</button>
    </form>
</body>
</html>

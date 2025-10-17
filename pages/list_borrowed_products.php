<?php
require('session.php');
confirm_logged_in();  // Ensure the user is logged in

// Include database connection
require 'db_connection.php';

// Get filter values
$customer_id = isset($_GET['customer_id']) ? intval($_GET['customer_id']) : null;
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : null;

// Create the query
$query = "SELECT bp.borrow_id, p.product_name, e.employee_name, bp.borrow_date, bp.status
          FROM borrowed_product bp
          JOIN product p ON bp.product_id = p.product_id
          JOIN employee e ON bp.employee_id = e.employee_id
          WHERE 1";

if ($customer_id) {
    $query .= " AND p.customer_id = ?";
}
if ($product_id) {
    $query .= " AND bp.product_id = ?";
}

$stmt = $conn->prepare($query);
if ($customer_id && $product_id) {
    $stmt->bind_param("ii", $customer_id, $product_id);
} elseif ($customer_id) {
    $stmt->bind_param("i", $customer_id);
} elseif ($product_id) {
    $stmt->bind_param("i", $product_id);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Borrowed Products</title>
</head>
<body>
    <h1>List Borrowed Products</h1>
    
    <form method="GET" action="list_borrowed_products.php">
        <label for="customer_id">Customer ID:</label>
        <input type="number" id="customer_id" name="customer_id" value="<?php echo $customer_id; ?>">

        <label for="product_id">Product ID:</label>
        <input type="number" id="product_id" name="product_id" value="<?php echo $product_id; ?>">

        <button type="submit">Filter</button>
    </form>

    <table border="1">
        <thead>
            <tr>
                <th>Borrow ID</th>
                <th>Product Name</th>
                <th>Employee Name</th>
                <th>Borrow Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['borrow_id']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['employee_name']; ?></td>
                    <td><?php echo $row['borrow_date']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>

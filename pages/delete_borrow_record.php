<?php
require('session.php');
confirm_logged_in();  // Ensure the user is logged in

// Include database connection
require 'db_connection.php';

// Handle deleting borrow record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $borrow_id = intval($_POST['borrow_id']);
    
    // Step 1: Delete the borrow record
    $delete_query = "DELETE FROM borrowed_product WHERE borrow_id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param("i", $borrow_id);
    $delete_stmt->execute();

    echo "Borrow record deleted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Borrow Record</title>
</head>
<body>
    <h1>Delete Borrow Record</h1>
    <form method="POST" action="delete_borrow_record.php">
        <label for="borrow_id">Enter Borrow ID:</label>
        <input type="number" id="borrow_id" name="borrow_id" required>

        <button type="submit">Delete Borrow Record</button>
    </form>
</body>
</html>

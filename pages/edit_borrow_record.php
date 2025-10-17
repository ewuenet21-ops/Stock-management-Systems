<?php
require('session.php');
confirm_logged_in();  // Ensure the user is logged in

// Include database connection
require 'db_connection.php';

// Handle editing borrow record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $borrow_id = intval($_POST['borrow_id']);
    $status = $_POST['status'];

    // Step 1: Update the borrow record
    $update_query = "UPDATE borrowed_product SET status = ? WHERE borrow_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("si", $status, $borrow_id);
    $update_stmt->execute();

    echo "Borrow record updated successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Borrow Record</title>
</head>
<body>
    <h1>Edit Borrow Record</h1>
    <form method="POST" action="edit_borrow_record.php">
        <label for="borrow_id">Enter Borrow ID:</label>
        <input type="number" id="borrow_id" name="borrow_id" required>

        <label for="status">Select Status:</label>
        <select name="status" id="status">
            <option value="Borrowed">Borrowed</option>
            <option value="Returned">Returned</option>
        </select>

        <button type="submit">Update Borrow Record</button>
    </form>
</body>
</html>


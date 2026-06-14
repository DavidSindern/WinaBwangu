<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $transaction_id = $_POST['transaction_id'];
    $booth_id = $_POST['booth_id'];
    $service_name = $_POST['service_name'];
    $transaction_amount = $_POST['transaction_amount'];

    // Insert transaction
    $sql = "INSERT INTO transactions (`Transaction ID`, `Booth ID`, `Transaction Amount`, `Service Name`) 
            VALUES (?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssds", $transaction_id, $booth_id, $transaction_amount, $service_name);
    
    if (mysqli_stmt_execute($stmt)) {
        // Redirect back with success message
        header("Location: transaction.php?success=1&id=" . $transaction_id);
        exit();
    } else {
        // Redirect back with error message
        header("Location: transaction.php?error=1");
        exit();
    }
    
    mysqli_stmt_close($stmt);
} else {
    header("Location: transaction.php");
    exit();
}

mysqli_close($conn);
?>
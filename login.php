<?php
session_start();  // Add this at the top
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "<script>alert('Email and password are required.'); window.location.href='index.php';</script>";
        exit;
    }

    // Check credentials and fetch UserID
    $sql = $conn->prepare("SELECT UserID, Password FROM users WHERE Email = ?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['Password'])) {
            $_SESSION['userid'] = $row['UserID'];  // Set session for dashboard access
            echo "<script>alert('Login successful! Redirecting...'); window.location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('Invalid password.'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Email not found.'); window.location.href='index.php';</script>";
    }
    $sql->close();
}
$conn->close();
?>
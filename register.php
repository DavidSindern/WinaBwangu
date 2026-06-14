<?php
session_start();  // Add this at the top
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate inputs
    if (empty($email) || empty($password)) {
        echo "<script>alert('Email and password are required.'); window.location.href='index.php';</script>";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.location.href='index.php';</script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkUser = $conn->prepare("SELECT * FROM users WHERE Email = ?");
    $checkUser->bind_param("s", $email);
    $checkUser->execute();
    $result = $checkUser->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists! Please use another.'); window.location.href='index.php';</script>";
    } else {
        // Insert new user (UserID auto-increments)
        $sql = $conn->prepare("INSERT INTO users (Email, Password) VALUES (?, ?)");
        $sql->bind_param("ss", $email, $hashed_password);
        
        if ($sql->execute()) {
            $newUserID = mysqli_insert_id($conn);
            // Auto-login after registration
            $_SESSION['userid'] = $newUserID;
            echo "<script>alert('Registration successful! Redirecting to your dashboard...'); window.location.href='dashboard.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
        $sql->close();
    }
    $checkUser->close();
}
$conn->close();
?>
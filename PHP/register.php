<?php
// register.php
// 🔑 Updated require to use your file name 'db.php'
require 'db.php'; 

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $number = trim($_POST['number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm-password'] ?? '';

    if (empty($name) || empty($email) || empty($number) || empty($password) || $password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields and ensure passwords match.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
        exit;
    }

    // Check if Email Already Exists (Email taken error)
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => '❌ **Email is already registered.** Please log in or use a different email.']);
            exit;
        }
    } catch (PDOException $e) {
        error_log("Email check failed: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'A database error occurred during the email check.']);
        exit;
    }

    // Hash Password and Insert User
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone_number, password_hash) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $number, $password_hash]);
        
        echo json_encode(['success' => true, 'message' => '✅ Registration successful! You can now log in.']);
        
    } catch (PDOException $e) {
        error_log("Registration failed: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An unexpected server error occurred during registration.']);
    }

} else {
    http_response_code(405); 
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
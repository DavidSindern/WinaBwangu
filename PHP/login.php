<?php
// login.php
// 🔑 Updated require to use your file name 'db.php'
require 'db.php'; 

session_start();

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please enter both email and password.']);
        exit;
    }

    // Fetch User by Email
    $stmt = $pdo->prepare("SELECT id, password_hash, name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Verify Password (Email and password don't match error)
        if (password_verify($password, $user['password_hash'])) {
            
            // Login Successful - Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            echo json_encode([
                'success' => true, 
                'message' => 'Login successful!',
                'user_name' => $user['name']
            ]);
            
        } else {
            // Password mismatch
            echo json_encode(['success' => false, 'message' => '🚫 **Invalid email or password.** Please try again.']);
        }
    } else {
        // Email not found (use same error message for security)
        echo json_encode(['success' => false, 'message' => '🚫 **Invalid email or password.** Please try again.']);
    }

} else {
    http_response_code(405); 
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
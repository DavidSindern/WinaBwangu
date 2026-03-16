<?php
// Start the session to access and manage session data
session_start();

// Unset all session variables
$_SESSION = array();

// If the session uses cookies, it's a good practice to delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

header("Location: ../index.php");
exit;
?>
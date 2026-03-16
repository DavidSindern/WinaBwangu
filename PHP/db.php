<?php
// db.php
$host = 'localhost';
$db   = 'wina_bwangu'; // <-- REPLACE with your DB name
$user = 'root';        // <-- REPLACE with your DB username
$pass = '';            // <-- REPLACE with your DB password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    header('Content-Type: application/json');
    // Die with a JSON response if connection fails (useful for AJAX debugging)
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]));
}
?>
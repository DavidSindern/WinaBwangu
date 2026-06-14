<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "wina_bwangu_db"; // use the exact name of your MySQL database

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>


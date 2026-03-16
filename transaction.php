<?php 
// Include the database connection file. The $pdo variable is initialized here.
include 'PHP/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Wina Bwangu</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/nav.css">
    <link rel="stylesheet" href="CSS/transaction.css">
</head>
<body>
    <!-- Desktop Sidebar -->
<section class="nav" id="sidebarNav">
    <h1>Wina Bwangu</h1>
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="transaction.php">Transaction</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="analytics.php">Analytics</a></li>
        </ul>
    </nav>

    <h2>Tools</h2>
    <nav>
        <ul>
            <li><a href="">Settings</a></li>
            <li><a href="">Help</a></li>
        </ul>
    </nav>

    <a href="">Logout</a>
</section>

<!-- Mobile Top Bar -->
<section class="mobile-nav">
    <div class="hamburger" id="hamburger">&#9776;</div>
    <h1>Wina Bwangu</h1>
</section>

<section class="nav-overlay" id="navOverlay">
    <div class="close" id="closeBtn">&times;</div>
    <h1>Wina Bwangu</h1>

    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="transaction.php">Transaction</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="analytics.php">Analytics</a></li>
        </ul>
    </nav>

    <h2>Tools</h2>
    <nav>
        <ul>
            <li><a href="">Settings</a></li>
            <li><a href="">Help</a></li>
        </ul>
    </nav>

    <a href="">Logout</a>
    </section>
    <script src="JS/nav.js"></script>
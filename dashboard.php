<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: index.php");
    exit;
}
?>
<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Wina Bwangu</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="nav.css">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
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

    <a href="logout.php">Logout</a>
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

    <a href="logout.php">Logout</a>
</section>

<!-- Main Content -->
<section class="main">
    <div class="total">
        <!-- Total Revenue -->
        <div class="tr" id="tr">
            <h2>Total Revenue</h2><br>
            <p>
                <?php
                    $q = "
                        SELECT SUM(t.`Transaction Amount` * s.`Revenue per Kwacha`) AS TotalRevenue
                        FROM transactions t
                        JOIN services s ON t.`Service Name` = s.`Service Name`
                    ";
                    $res = $conn->query($q);
                    $row = $res->fetch_assoc();
                    echo 'K ' . number_format((float)$row['TotalRevenue'], 2);
                ?>
            </p>
        </div>

        <!-- Total Capital -->
        <div class="tc" id="tc">
            <h2>Total Capital</h2><br>
            <p>
                <?php
                    $q = "SELECT SUM(`Monthly Limit`) AS TotalCapital FROM services";
                    $res = $conn->query($q);
                    $row = $res->fetch_assoc();
                    echo 'K ' . number_format((float)$row['TotalCapital'], 2);
                ?>
            </p>
        </div>

        <!-- Total Transactions -->
        <div class="tt" id="tt">
            <h2>Total Transactions</h2><br>
            <p>
                <?php
                    $q = "SELECT COUNT(*) AS TotalTx FROM transactions";
                    $res = $conn->query($q);
                    $row = $res->fetch_assoc();
                    echo (int)$row['TotalTx'];
                ?>
            </p>
        </div>
    </div>

    <div class="service">
        <div class="usage"><br>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Monthly Limit</th>
                        <th>Used</th>
                        <th>Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $q = "
                            SELECT s.`Service Name`, s.`Monthly Limit`,
                                COALESCE(SUM(t.`Transaction Amount`), 0) AS Used
                            FROM services s
                            LEFT JOIN transactions t ON s.`Service Name` = t.`Service Name`
                            GROUP BY s.`Service Name`, s.`Monthly Limit`
                            ORDER BY FIELD(s.`Service Name`, 'Airtel Money', 'MTN Money', 'Zamtel Money', 'FNB', 'Zanaco')
                        ";
                        $res = $conn->query($q);

                        while ($row = $res->fetch_assoc()) {
                            $remaining = (float)$row['Monthly Limit'] - (float)$row['Used'];
                            $color = $remaining >= 0 ? '#008000' : '#FE0000';

                            echo "<tr>
                                <td>{$row['Service Name']}</td>
                                <td>K " . number_format((float)$row['Monthly Limit'], 0) . "</td>
                                <td>K " . number_format((float)$row['Used'], 0) . "</td>
                                <td style='color:$color; font-weight:bold;'>K " . number_format($remaining, 0) . "</td>
                            </tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="frequency">
            Frequency Placeholder
        </div>
    </div>
</section>
<script src="nav.js"></script>
<script src="performance.js"></script>
</body>
</html>

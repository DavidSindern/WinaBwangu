<?php
include 'db_connect.php';

// Get analytics data
$revenueData = [];
$servicePerformance = [];
$boothPerformance = [];
$topTransactions = [];

// Total Revenue (matching dashboard calculation)
$totalRevenueQuery = "
    SELECT SUM(t.`Transaction Amount` * s.`Revenue per Kwacha`) AS total_revenue
    FROM transactions t
    JOIN services s ON t.`Service Name` = s.`Service Name`
";
$totalResult = mysqli_query($conn, $totalRevenueQuery);
$totalRevenue = mysqli_fetch_assoc($totalResult);

// Total Transactions and Average
$transactionsQuery = "SELECT 
    COUNT(*) as total_transactions,
    AVG(`Transaction Amount`) as avg_transaction
FROM transactions";
$transactionsResult = mysqli_query($conn, $transactionsQuery);
$transactions = mysqli_fetch_assoc($transactionsResult);

// Total Capital (matching dashboard)
$totalCapitalQuery = "SELECT SUM(`Monthly Limit`) AS total_capital FROM services";
$totalCapitalResult = mysqli_query($conn, $totalCapitalQuery);
$totalCapital = mysqli_fetch_assoc($totalCapitalResult);

// Today's Revenue (matching dashboard)
$todayRevenueQuery = "
    SELECT SUM(t.`Transaction Amount` * s.`Revenue per Kwacha`) AS today_revenue
    FROM transactions t
    JOIN services s ON t.`Service Name` = s.`Service Name`
    WHERE DATE(t.`Transaction ID`) = CURDATE()
";
$todayRevenueResult = mysqli_query($conn, $todayRevenueQuery);
$todayRevenue = mysqli_fetch_assoc($todayRevenueResult);

// Revenue by Service (for pie chart - using revenue after commission)
$serviceRevenueQuery = "SELECT 
    t.`Service Name`,
    SUM(t.`Transaction Amount` * s.`Revenue per Kwacha`) as revenue,
    COUNT(*) as transactions,
    s.`Revenue per Kwacha`,
    s.`Monthly Limit`
FROM transactions t
JOIN services s ON t.`Service Name` = s.`Service Name`
GROUP BY t.`Service Name`
ORDER BY revenue DESC";
$serviceResult = mysqli_query($conn, $serviceRevenueQuery);
while ($row = mysqli_fetch_assoc($serviceResult)) {
    $servicePerformance[] = $row;
}

// Service Usage (for table - using transaction amounts only)
$serviceUsageQuery = "SELECT 
    t.`Service Name`,
    SUM(t.`Transaction Amount`) as amount_utilized,
    COUNT(*) as transactions,
    s.`Revenue per Kwacha`,
    s.`Monthly Limit`
FROM transactions t
JOIN services s ON t.`Service Name` = s.`Service Name`
GROUP BY t.`Service Name`
ORDER BY amount_utilized DESC";
$serviceUsageResult = mysqli_query($conn, $serviceUsageQuery);

// Revenue by Booth (using revenue after commission)
$boothRevenueQuery = "SELECT 
    t.`Booth ID`,
    b.`Location`,
    SUM(t.`Transaction Amount` * s.`Revenue per Kwacha`) as revenue,
    COUNT(*) as transactions
FROM transactions t
JOIN services s ON t.`Service Name` = s.`Service Name`
JOIN booths b ON t.`Booth ID` = b.`BoothID`
GROUP BY t.`Booth ID`
ORDER BY revenue DESC";
$boothResult = mysqli_query($conn, $boothRevenueQuery);
while ($row = mysqli_fetch_assoc($boothResult)) {
    $boothPerformance[] = $row;
}

// Top Recent Transactions
$topTransactionsQuery = "SELECT 
    `Transaction ID`,
    `Booth ID`,
    `Service Name`,
    `Transaction Amount`
FROM transactions 
ORDER BY `Transaction Amount` DESC 
LIMIT 10";
$topResult = mysqli_query($conn, $topTransactionsQuery);
while ($row = mysqli_fetch_assoc($topResult)) {
    $topTransactions[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Wina Bwangu</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="nav.css">
    <link rel="stylesheet" href="analytics.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <li><a href="analytics.php" class="active">Analytics</a></li>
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
                <li><a href="analytics.php" class="active">Analytics</a></li>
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

    <script src="nav.js"></script>

    <section class="main">
        <!-- Key Metrics - Matching Dashboard -->
        <div class="total">
            <div class="metric-card">
                <h2>Total Revenue</h2>
                <p class="metric-value">ZMW <?php echo number_format((float)$totalRevenue['total_revenue'], 2); ?></p>
                <small>All-time revenue</small>
            </div>
            
            <div class="metric-card">
                <h2>Total Capital</h2>
                <p class="metric-value">ZMW <?php echo number_format((float)$totalCapital['total_capital'], 2); ?></p>
                <small>Monthly limits total</small>
            </div>
            
            <div class="metric-card">
                <h2>Total Transactions</h2>
                <p class="metric-value"><?php echo number_format((int)$transactions['total_transactions']); ?></p>
                <small>All transactions</small>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts">
            <div class="chart-card">
                <h3>Revenue by Service</h3>
                <canvas id="serviceRevenueChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Booth Performance</h3>
                <canvas id="boothPerformanceChart"></canvas>
            </div>
        </div>

        <!-- Service Performance Table -->
        <div class="analytics-section">
            <h3>Service Performance</h3>
            <div class="table-container">
                <table class="analytics-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Amount Utilized</th>
                            <th>Transactions</th>
                            <th>Revenue Rate</th>
                            <th>Monthly Limit</th>
                            <th>Utilization</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        while ($service = mysqli_fetch_assoc($serviceUsageResult)): 
                            $utilization = ($service['amount_utilized'] / $service['Monthly Limit']) * 100;
                            $utilizationClass = $utilization > 80 ? 'high-util' : ($utilization > 50 ? 'medium-util' : 'low-util');
                        ?>
                        <tr>
                            <td class="service-<?php echo strtolower(str_replace(' ', '-', $service['Service Name'])); ?>">
                                <?php echo htmlspecialchars($service['Service Name']); ?>
                            </td>
                            <td>ZMW <?php echo number_format($service['amount_utilized'], 2); ?></td>
                            <td><?php echo number_format($service['transactions']); ?></td>
                            <td><?php echo number_format($service['Revenue per Kwacha'], 3); ?></td>
                            <td>ZMW <?php echo number_format($service['Monthly Limit']); ?></td>
                            <td class="utilization-container">
                                <div class="utilization-bar">
                                    <div class="utilization-fill <?php echo $utilizationClass; ?>" 
                                         style="width: <?php echo min($utilization, 100); ?>%">
                                        <?php echo number_format($utilization, 1); ?>%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Booth Performance -->
        <div class="analytics-section">
            <h3>Booth Performance</h3>
            <div class="table-container">
                <table class="analytics-table">
                    <thead>
                        <tr>
                            <th>Booth</th>
                            <th>Location</th>
                            <th>Revenue</th>
                            <th>Transactions</th>
                            <th>Avg. Transaction</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($boothPerformance as $booth): 
                            $avgTransaction = $booth['revenue'] / $booth['transactions'];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booth['Booth ID']); ?></td>
                            <td><?php echo htmlspecialchars($booth['Location']); ?></td>
                            <td>ZMW <?php echo number_format($booth['revenue'], 2); ?></td>
                            <td><?php echo number_format($booth['transactions']); ?></td>
                            <td>ZMW <?php echo number_format($avgTransaction, 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Transactions -->
        <div class="analytics-section">
            <h3>Top 10 Largest Transactions</h3>
            <div class="table-container">
                <table class="analytics-table">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Booth</th>
                            <th>Service</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($topTransactions as $transaction): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($transaction['Transaction ID']); ?></td>
                            <td><?php echo htmlspecialchars($transaction['Booth ID']); ?></td>
                            <td class="service-<?php echo strtolower(str_replace(' ', '-', $transaction['Service Name'])); ?>">
                                <?php echo htmlspecialchars($transaction['Service Name']); ?>
                            </td>
                            <td class="amount-highlight">ZMW <?php echo number_format($transaction['Transaction Amount'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        // Service Revenue Chart - Using revenue after commission
        const serviceCtx = document.getElementById('serviceRevenueChart').getContext('2d');
        const serviceChart = new Chart(serviceCtx, {
            type: 'pie',
            data: {
                labels: [<?php echo implode(',', array_map(function($s) { return "'" . $s['Service Name'] . "'"; }, $servicePerformance)); ?>],
                datasets: [{
                    data: [<?php echo implode(',', array_map(function($s) { return $s['revenue']; }, $servicePerformance)); ?>],
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                        '#FF9F40', '#FF6384', '#C9CBCF'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ZMW ${value.toFixed(2)} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Booth Performance Chart - Using revenue after commission
        const boothCtx = document.getElementById('boothPerformanceChart').getContext('2d');
        const boothChart = new Chart(boothCtx, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($b) { return "'" . $b['Booth ID'] . "'"; }, $boothPerformance)); ?>],
                datasets: [{
                    label: 'Revenue (ZMW)',
                    data: [<?php echo implode(',', array_map(function($b) { return $b['revenue']; }, $boothPerformance)); ?>],
                    backgroundColor: '#555',
                    borderColor: '#333',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Revenue: ZMW ${context.raw.toFixed(2)}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'ZMW ' + value.toFixed(2);
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
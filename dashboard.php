<?php 
// Include the database connection file. The $pdo variable is initialized here.
include 'PHP/db.php'; 

session_start();
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to the index/login page
    header('Location: index.php'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Wina Bwangu | Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/nav.css">
    <link rel="stylesheet" href="CSS/dashboard.css">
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

    <a href="PHP/logout.php">Logout</a>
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

    <a href="PHP/logout.php">Logout</a>
    </section>
    
    <!-- Main Content -->
    <section class="main">
        <div class="total">
            <!-- Total Revenue -->
            <div class="tr" id="tr">
                <h2>Total Revenue</h2><br>
                <p>
                    <?php
                        $q = "SELECT SUM(TransactionAmount * RevenuePerKwacha) AS TotalRevenue FROM transactions";
                        $res = $pdo->query($q);
                        $row = $res->fetch();
                        echo "K " . number_format((float)$row['TotalRevenue'], 2);
                    ?>
                </p>
            </div>

            <!-- Total Capital -->
            <div class="tc" id="tc">
                <h2>Total Capital</h2><br>
                <p>
                    <?php
                        $q = "SELECT SUM(MonthlyLimit) AS TotalCapital FROM services";
                        $res = $pdo->query($q);
                        $row = $res->fetch();
                        echo "K " . number_format((float)$row['TotalCapital'], 2);
                    ?>
                </p>
            </div>

            <!-- Total Transactions -->
            <div class="tt" id="tt">
                <h2>Total Transactions</h2><br>
                <p>
                    <?php
                        $q = "SELECT COUNT(*) AS TotalTx FROM transactions";
                        $res = $pdo->query($q);
                        $row = $res->fetch();
                        echo (int)$row['TotalTx'];
                    ?>
                </p>
            </div>
        </div>

        <div class="charts">
            <div class="bar-chart" id="bar-chart">
                <canvas id="barChartCanvas"></canvas>
            </div>
            <div class="pie-chart" id="pie-chart">
                <div class="pie-container">
                    <canvas id="pieChartCanvas"></canvas>
                </div>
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
                                SELECT s.Service, s.MonthlyLimit,
                                    COALESCE(SUM(t.TransactionAmount),0) AS Used
                                FROM services s
                                LEFT JOIN transactions t ON s.Service = t.Service
                                GROUP BY s.Service, s.MonthlyLimit
                                ORDER BY FIELD(s.Service, 'Airtel Money', 'MTN Money', 'Zamtel Money', 'FNB', 'Zanaco')
                            ";
                            $res = $pdo->query($q);

                            while($row = $res->fetch()) {
                                $remaining = (float)$row['MonthlyLimit'] - (float)$row['Used'];
                                $color = $remaining >= 0 ? "#008000" : "#FE0000";

                                echo "<tr>
                                    <td>{$row['Service']}</td>
                                    <td>K " . number_format((float)$row['MonthlyLimit'], 0) . "</td>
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
    <script src="JS/nav.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <?php
        // Bar chart data
        $q = "SELECT Booth, SUM(TransactionAmount) AS Total FROM transactions GROUP BY Booth ORDER BY Booth";
        $res = $pdo->query($q);

        $booths = [];
        $totals = [];

        while($row = $res->fetch()) {
            $booths[] = $row['Booth'];
            $totals[] = (float)$row['Total']; // force numeric
        }

        // Pie chart data
        $q2 = "SELECT Service, SUM(TransactionAmount) AS Total 
                FROM transactions 
                GROUP BY Service 
                ORDER BY FIELD(Service, 'Airtel Money','MTN Money','Zamtel Money','FNB','Zanaco')";
        $res2 = $pdo->query($q2);

        $services = [];
        $serviceTotals = [];

        while($row = $res2->fetch()) {
            $services[] = $row['Service'];
            $serviceTotals[] = (float)$row['Total']; // force numeric
        }
    ?>

    <script>
    const ctx = document.getElementById('barChartCanvas').getContext('2d');
    const ctxPie = document.getElementById('pieChartCanvas').getContext('2d');

    Chart.register(ChartDataLabels);

    // Bar Chart (Booths)
    const barChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($booths); ?>,
            datasets: [{
                label: 'Total per Booth (K)',
                data: <?php echo json_encode($totals); ?>,
                backgroundColor: '#2c2c2c'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false },
                datalabels: {
                    anchor: 'end',
                    align: 'end',
                    color: '#2c2c2c',
                    font: { weight: 'bold' },
                    formatter: function(value) { return 'K ' + value.toLocaleString(); }
                }
            },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Pie Chart (Services)
    const pieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($services); ?>,
            datasets: [{
                data: <?php echo json_encode($serviceTotals); ?>.map(v => Number(v) || 0),
                backgroundColor: [
    '#EE1C25', // Airtel
    '#FFD100', // MTN
    '#009739', // Zamtel
    '#00A9E0', // FNB
    '#8A1538'  // Zanaco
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
                        generateLabels: function(chart) {
                            const data = chart.data.datasets[0].data.map(v => Number(v) || 0);
                            const labels = chart.data.labels;
                            const total = data.reduce((a,b) => a+b,0) || 1;
                            return labels.map((lab, i) => {
                                const value = data[i] || 0;
                                const pct = ((value*100)/total).toFixed(1) + '%';
                                return {
                                    text: `${lab} — ${pct}`,
                                    fillStyle: chart.data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        },
                        boxWidth: 14,
                        padding: 10,
                        font: { size: 12 }
                    }
                },
                tooltip: { enabled: true },
                datalabels: { display: false }
            }
        }
    });
    </script>
</body>
</html>
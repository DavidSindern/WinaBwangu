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
    <title>Wina Bwangu</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/nav.css">
    <link rel="stylesheet" href="CSS/history.css">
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

<script src="JS/nav.js"></script>

<section class="main">
    <h2>Transaction History</h2>
    
    <div class="filters">
        <label for="filterBooth">Booth:</label>
        <select id="filterBooth">
            <option value="">All</option>
            <?php
                $qBooth = "SELECT DISTINCT Booth FROM transactions ORDER BY Booth";
                $resBooth = $pdo->query($qBooth);
                while($b = $resBooth->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value='{$b['Booth']}'>{$b['Booth']}</option>";
                }
            ?>
        </select>

        <label for="filterService">Service:</label>
        <select id="filterService">
            <option value="">All</option>
            <?php
                $qService = "SELECT DISTINCT Service FROM transactions ORDER BY Service";
                $resService = $pdo->query($qService);
                while($s = $resService->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value='{$s['Service']}'>{$s['Service']}</option>";
                }
            ?>
        </select>
    </div>

    <table>
        <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Booth</th>
                <th>Location</th>
                <th>Service</th>
                <th>Revenue/Kwacha</th>
                <th>Transaction Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $q = "SELECT TransactionID, Booth, Location, Service, RevenuePerKwacha, TransactionAmount 
                      FROM transactions 
                      ORDER BY TransactionID";
                $res = $pdo->query($q);
                while($row = $res->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                        <td>{$row['TransactionID']}</td>
                        <td>{$row['Booth']}</td>
                        <td>{$row['Location']}</td>
                        <td>{$row['Service']}</td>
                        <td>{$row['RevenuePerKwacha']}</td>
                        <td>K " . number_format($row['TransactionAmount'], 0) . "</td>
                    </tr>";
                }
            ?>
        </tbody>
    </table>
</section>

<script>
const filterBooth = document.getElementById('filterBooth');
const filterService = document.getElementById('filterService');
const table = document.querySelector('table tbody');

// Service order (fixed)
const serviceOrder = ["Airtel Money", "MTN Money", "Zamtel Money", "FNB", "Zanaco"];

// Function: apply filter
function filterTable() {
    const boothValue = filterBooth.value.toLowerCase();
    const serviceValue = filterService.value.toLowerCase();

    Array.from(table.rows).forEach(row => {
        const boothText = row.cells[1].textContent.toLowerCase();
        const serviceText = row.cells[3].textContent.toLowerCase();

        if (
            (boothValue === "" || boothText === boothValue) &&
            (serviceValue === "" || serviceText === serviceValue)
        ) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Function: refresh service options based on booth
function updateServiceOptions() {
    const boothValue = filterBooth.value.toLowerCase();
    const availableServices = new Set();

    // Always keep "All" option
    filterService.innerHTML = '<option value="">All</option>';

    Array.from(table.rows).forEach(row => {
        const boothText = row.cells[1].textContent.toLowerCase();
        const serviceText = row.cells[3].textContent;

        if (boothValue === "" || boothText === boothValue) {
            availableServices.add(serviceText);
        }
    });

    // Rebuild dropdown in fixed order
    serviceOrder.forEach(service => {
        if (availableServices.has(service)) {
            filterService.innerHTML += `<option value="${service}">${service}</option>`;
        }
    });

    // Reset service filter when booth changes
    filterService.value = "";
    filterTable();
}

// Event listeners
filterBooth.addEventListener('change', updateServiceOptions);
filterService.addEventListener('change', filterTable);
</script>

</body>
</html>

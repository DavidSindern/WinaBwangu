<?php 
include 'db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Wina Bwangu</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="nav.css">
    <link rel="stylesheet" href="history.css">
</head>
<body>

<!-- Desktop Sidebar -->
<section class="nav" id="sidebarNav">
    <h1>Wina Bwangu</h1>
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="transaction.php">Transaction</a></li>
            <li><a href="history.php" class="active">History</a></li>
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
            <li><a href="history.php" class="active">History</a></li>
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

<script src="nav.js"></script>
<script src="performance.js"></script>

<section class="main">
    <h2>Transaction History</h2>
    
    <div class="filters">
        <label for="filterBooth">Booth:</label>
        <select id="filterBooth">
            <option value="">All</option>
            <?php
                $qBooth = "SELECT DISTINCT `Booth ID` FROM `transactions` ORDER BY `Booth ID`";
                $resBooth = $conn->query($qBooth);
                while($b = $resBooth->fetch_assoc()) {
                    echo "<option value='{$b['Booth ID']}'>{$b['Booth ID']}</option>";
                }
            ?>
        </select>

        <label for="filterService">Service:</label>
        <select id="filterService">
            <option value="">All</option>
            <?php
                $qService = "SELECT DISTINCT `Service Name` FROM `transactions` ORDER BY `Service Name`";
                $resService = $conn->query($qService);
                while($s = $resService->fetch_assoc()) {
                    echo "<option value='{$s['Service Name']}'>{$s['Service Name']}</option>";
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
            // Fetch and display all transactions
$q = "SELECT 
        t.`Transaction ID`, 
        b.`BoothID`, 
        b.`Location`, 
        s.`Service Name`, 
        s.`Revenue Per Kwacha`, 
        t.`Transaction Amount`
      FROM `transactions` AS t
      JOIN `booths` AS b ON t.`Booth ID` = b.`BoothID`
      JOIN `services` AS s ON t.`Service Name` = s.`Service Name`
      ORDER BY t.`Transaction ID`";

$res = $conn->query($q);
while($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['Transaction ID']}</td>
        <td>{$row['BoothID']}</td>
        <td>{$row['Location']}</td>
        <td>{$row['Service Name']}</td>
        <td>{$row['Revenue Per Kwacha']}</td>
        <td>K " . number_format($row['Transaction Amount'], 2) . "</td>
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

const serviceOrder = ["Airtel Money", "MTN Money", "Zamtel Money", "FNB", "Zanaco"];

function filterTable() {
    const boothValue = filterBooth.value.toLowerCase();
    const serviceValue = filterService.value.toLowerCase();

    Array.from(table.rows).forEach(row => {
        const boothText = row.cells[1].textContent.toLowerCase();
        const serviceText = row.cells[3].textContent.toLowerCase();

        row.style.display =
            (boothValue === "" || boothText === boothValue) &&
            (serviceValue === "" || serviceText === serviceValue)
            ? ''
            : 'none';
    });
}

function updateServiceOptions() {
    const boothValue = filterBooth.value.toLowerCase();
    const availableServices = new Set();
    filterService.innerHTML = '<option value="">All</option>';

    Array.from(table.rows).forEach(row => {
        const boothText = row.cells[1].textContent.toLowerCase();
        const serviceText = row.cells[3].textContent;
        if (boothValue === "" || boothText === boothValue) {
            availableServices.add(serviceText);
        }
    });

    serviceOrder.forEach(service => {
        if (availableServices.has(service)) {
            filterService.innerHTML += `<option value="${service}">${service}</option>`;
        }
    });

    filterService.value = "";
    filterTable();
}

filterBooth.addEventListener('change', updateServiceOptions);
filterService.addEventListener('change', filterTable);
</script>

</body>
</html>

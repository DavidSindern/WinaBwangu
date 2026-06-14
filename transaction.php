<?php 
include 'db_connect.php';

// Get the next Transaction ID
function getNextTransactionID($conn) {
    $sql = "SELECT `Transaction ID` FROM transactions ORDER BY `Transaction ID` DESC LIMIT 1";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $lastID = $row['Transaction ID'];
        $number = intval(substr($lastID, 2)) + 1;
        return 'WB' . str_pad($number, 7, '0', STR_PAD_LEFT);
    } else {
        return 'WB0000001';
    }
}

// Get all booths
$booths = [];
$boothResult = mysqli_query($conn, "SELECT `BoothID`, `Location` FROM booths ORDER BY `BoothID`");
if ($boothResult) {
    while ($row = mysqli_fetch_assoc($boothResult)) {
        $booths[] = $row;
    }
}

// Get services by booth from transaction history
$servicesByBooth = [];
$boothServiceResult = mysqli_query($conn, 
    "SELECT DISTINCT `Booth ID`, `Service Name` 
     FROM transactions 
     ORDER BY `Booth ID`, `Service Name`"
);

if ($boothServiceResult) {
    while ($row = mysqli_fetch_assoc($boothServiceResult)) {
        $boothID = $row['Booth ID'];
        $serviceName = $row['Service Name'];
        if (!isset($servicesByBooth[$boothID])) {
            $servicesByBooth[$boothID] = [];
        }
        $servicesByBooth[$boothID][] = $serviceName;
    }
}

// Get all services with revenue rates
$servicesWithRevenue = [];
$serviceResult = mysqli_query($conn, "SELECT `Service Name`, `Revenue per Kwacha` FROM services ORDER BY `Service Name`");
if ($serviceResult) {
    while ($row = mysqli_fetch_assoc($serviceResult)) {
        $servicesWithRevenue[$row['Service Name']] = floatval($row['Revenue per Kwacha']);
    }
}

$allServices = array_keys($servicesWithRevenue);
$nextTransactionID = getNextTransactionID($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Wina Bwangu</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="nav.css">
    <link rel="stylesheet" href="transaction.css">
</head>
<body>
    <!-- Desktop Sidebar -->
    <section class="nav" id="sidebarNav">
        <h1>Wina Bwangu</h1>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="transaction.php" class="active">Transaction</a></li>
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
                <li><a href="transaction.php" class="active">Transaction</a></li>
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

    <script src="nav.js"></script>

    <!-- Revenue Confirmation Popup -->
    <div class="popup-overlay" id="revenuePopup">
        <div class="popup-content">
            <h3>Revenue Confirmation</h3>
            <div class="transaction-details">
                <p><strong>Booth:</strong> <span id="popupBooth"></span></p>
                <p><strong>Service:</strong> <span id="popupService"></span></p>
                <p><strong>Amount:</strong> ZMW <span id="popupAmount"></span></p>
                <p><strong>Revenue Rate:</strong> <span id="popupRate"></span> per ZMW</p>
            </div>
            <div class="revenue-amount" id="revenueAmount">
                Revenue: ZMW 0.00
            </div>
            <p>Please confirm this transaction:</p>
            <div class="popup-buttons">
                <button type="button" class="popup-btn cancel-btn" id="cancelTransaction">Cancel</button>
                <button type="button" class="popup-btn approve-btn" id="approveTransaction">Approve</button>
            </div>
        </div>
    </div>

    <section class="main">
        <div class="newtransaction">
            <h2>New Transaction</h2>
            <form action="process_transaction.php" method="POST" id="transactionForm">
                <!-- Auto-generated Transaction ID (hidden but displayed) -->
                <div class="form-group">
                    <label for="transaction_id">Transaction ID:</label>
                    <input type="text" id="transaction_id" name="transaction_id" value="<?php echo htmlspecialchars($nextTransactionID); ?>" readonly class="readonly-field">
                    <small>Automatically generated</small>
                </div>

                <!-- Booth Selection -->
                <div class="form-group">
                    <label for="booth_id">Booth Location:</label>
                    <select id="booth_id" name="booth_id" required>
                        <option value="">Select Booth</option>
                        <?php foreach($booths as $booth): ?>
                            <option value="<?php echo htmlspecialchars($booth['BoothID']); ?>">
                                <?php echo htmlspecialchars($booth['BoothID'] . ' - ' . $booth['Location']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Service Selection -->
                <div class="form-group">
                    <label for="service_name">Service:</label>
                    <select id="service_name" name="service_name" required>
                        <option value="">Select Service</option>
                        <!-- Services will be dynamically loaded here -->
                    </select>
                </div>

                <!-- Transaction Amount -->
                <div class="form-group">
                    <label for="transaction_amount">Transaction Amount (ZMW):</label>
                    <input type="number" id="transaction_amount" name="transaction_amount" step="0.01" min="0.01" required placeholder="0.00">
                    
                    <!-- Quick Amount Buttons -->
                    <div class="quick-amounts">
                        <button type="button" class="quick-amount-btn" data-amount="10">ZMW 10</button>
                        <button type="button" class="quick-amount-btn" data-amount="100">ZMW 100</button>
                        <button type="button" class="quick-amount-btn" data-amount="1000">ZMW 1,000</button>
                    </div>
                </div>

                <button type="button" class="submit-btn" id="submitTransactionBtn">Submit Transaction</button>
            </form>
    </section>

    <script>
        // Services data from PHP
        const servicesByBooth = <?php echo json_encode($servicesByBooth); ?>;
        const servicesWithRevenue = <?php echo json_encode($servicesWithRevenue); ?>;
        const allServices = <?php echo json_encode($allServices); ?>;

        // DOM Elements
        const transactionForm = document.getElementById('transactionForm');
        const submitBtn = document.getElementById('submitTransactionBtn');
        const revenuePopup = document.getElementById('revenuePopup');
        const cancelBtn = document.getElementById('cancelTransaction');
        const approveBtn = document.getElementById('approveTransaction');
        const revenueAmount = document.getElementById('revenueAmount');
        const popupBooth = document.getElementById('popupBooth');
        const popupService = document.getElementById('popupService');
        const popupAmount = document.getElementById('popupAmount');
        const popupRate = document.getElementById('popupRate');

        // Function to update services based on selected booth
        function updateServices(boothID) {
            const serviceSelect = document.getElementById('service_name');
            serviceSelect.innerHTML = '<option value="">Select Service</option>';
            
            let services = [];
            
            if (boothID && servicesByBooth[boothID]) {
                services = servicesByBooth[boothID];
            } else if (boothID) {
                services = allServices;
            } else {
                services = allServices;
            }
            
            services.forEach(service => {
                const option = document.createElement('option');
                option.value = service;
                option.textContent = service;
                serviceSelect.appendChild(option);
            });
        }

        // Calculate revenue
        function calculateRevenue(amount, serviceName) {
            const revenueRate = servicesWithRevenue[serviceName] || 0;
            const revenue = amount * revenueRate;
            return {
                revenue: revenue.toFixed(2),
                rate: revenueRate
            };
        }

        // Show revenue popup
        function showRevenuePopup() {
            const boothSelect = document.getElementById('booth_id');
            const serviceSelect = document.getElementById('service_name');
            const amountInput = document.getElementById('transaction_amount');
            
            const selectedBooth = boothSelect.options[boothSelect.selectedIndex];
            const selectedService = serviceSelect.options[serviceSelect.selectedIndex];
            const amount = parseFloat(amountInput.value);
            
            if (!selectedBooth.value || !selectedService.value || !amount || amount <= 0) {
                alert('Please fill in all fields with valid values.');
                return;
            }
            
            // Calculate revenue
            const revenueData = calculateRevenue(amount, selectedService.value);
            
            // Update popup content
            popupBooth.textContent = selectedBooth.text;
            popupService.textContent = selectedService.text;
            popupAmount.textContent = amount.toFixed(2);
            popupRate.textContent = revenueData.rate;
            revenueAmount.textContent = `Revenue: ZMW ${revenueData.revenue}`;
            
            // Show popup
            revenuePopup.style.display = 'flex';
        }

        // Hide revenue popup
        function hideRevenuePopup() {
            revenuePopup.style.display = 'none';
        }

        // Submit form (after approval)
        function submitForm() {
            transactionForm.submit();
        }

        // Event Listeners
        document.getElementById('booth_id').addEventListener('change', function() {
            updateServices(this.value);
        });

        submitBtn.addEventListener('click', showRevenuePopup);
        cancelBtn.addEventListener('click', hideRevenuePopup);
        approveBtn.addEventListener('click', submitForm);

        // Close popup when clicking outside
        revenuePopup.addEventListener('click', function(e) {
            if (e.target === revenuePopup) {
                hideRevenuePopup();
            }
        });

        // Quick amount buttons functionality
        document.querySelectorAll('.quick-amount-btn').forEach(button => {
            button.addEventListener('click', function() {
                const amount = this.getAttribute('data-amount');
                document.getElementById('transaction_amount').value = amount;
            });
        });

        // Real-time amount formatting
        document.getElementById('transaction_amount').addEventListener('blur', function(e) {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });

        // Initialize services on page load
        document.addEventListener('DOMContentLoaded', function() {
            const initialBooth = document.getElementById('booth_id').value;
            updateServices(initialBooth);
        });
    </script>

</body>
</html>
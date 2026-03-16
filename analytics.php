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
    <title>Analytics - Wina Bwangu</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="CSS/nav.css" />
    <link rel="stylesheet" href="CSS/analytics.css" />
</head>
<body>

<!-- Sidebar -->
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

<!-- Mobile top -->
<section class="mobile-nav">
    <div class="hamburger" id="hamburger">&#9776;</div>
    <h1>Wina Bwangu</h1>
</section>

<!-- overlay nav -->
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

<!-- MAIN -->
<section class="main">
    <h2>Analytics</h2>

    <!-- 1️⃣ Revenue per Booth -->
    <div class="filters">
        <label for="filterBarService">Service:</label>
        <select id="filterBarService">
            <option value="">All Services</option>
            <?php
            $rs = $pdo->query("
                SELECT DISTINCT Service FROM transactions 
                ORDER BY FIELD(Service, 'Airtel Money', 'MTN Money', 'Zamtel Money', 'FNB', 'Zanaco')
            ");
            while ($r = $rs->fetch(PDO::FETCH_ASSOC)) {
                $s = htmlspecialchars($r['Service']);
                echo "<option value=\"{$s}\">{$s}</option>";
            }
            ?>
        </select>
    </div>

    <div class="chart-container">
        <h3>Revenue per Booth</h3>
        <canvas id="chartBar"></canvas>
    </div>

    <!-- 2️⃣ Pie + 3️⃣ Revenue vs Total Transferred -->
    <div class="pie-container">
        <div class="chart-wrapper chart-flex-3">
            <form>
                <label for="filterPieBooth">Booth:</label>
                <select id="filterPieBooth">
                    <option value="">All Booths</option>
                    <?php
                    $rb = $pdo->query("SELECT DISTINCT Booth FROM transactions ORDER BY Booth");
                    while ($b = $rb->fetch(PDO::FETCH_ASSOC)) {
                        $bn = htmlspecialchars($b['Booth']);
                        echo "<option value=\"{$bn}\">{$bn}</option>";
                    }
                    ?>
                </select>
            </form>
            <div class="chart-container">
                <h3>Revenue Contribution by Service</h3>
                <canvas id="chartPie"></canvas>
            </div>
        </div>

        <div class="chart-wrapper chart-flex-2">
            <form>
                <label for="filterRevBooth">Booth:</label>
                <select id="filterRevBooth">
                    <option value="">All Booths</option>
                    <?php
                    $rb2 = $pdo->query("SELECT DISTINCT Booth FROM transactions ORDER BY Booth");
                    while ($b = $rb2->fetch(PDO::FETCH_ASSOC)) {
                        $bn = htmlspecialchars($b['Booth']);
                        echo "<option value=\"{$bn}\">{$bn}</option>";
                    }
                    ?>
                </select>
            </form>
            <div class="chart-container">
                <h3>Revenue vs Total Transferred Amount</h3>
                <canvas id="chartRevCap"></canvas>
            </div>
        </div>
    </div>

    <!-- 4️⃣ Efficiency Index -->
    <div class="chart-wrapper">
        <form>
            <label for="filterEffBooth">Booth:</label>
            <select id="filterEffBooth">
                <option value="">All Booths</option>
                <?php
                $rb3 = $pdo->query("SELECT DISTINCT Booth FROM transactions ORDER BY Booth");
                while ($b = $rb3->fetch(PDO::FETCH_ASSOC)) {
                    $bn = htmlspecialchars($b['Booth']);
                    echo "<option value=\"{$bn}\">{$bn}</option>";
                }
                ?>
            </select>
        </form>
        <div class="chart-container">
            <h3>Efficiency Index (Revenue ÷ Total Transferred)</h3>
            <canvas id="chartEfficiency"></canvas>
        </div>
    </div>

    <!-- 5️⃣ Booth Performance -->
    <div class="chart-wrapper">
        <form>
            <label for="filterBoothService">Service:</label>
            <select id="filterBoothService">
                <option value="">All Services</option>
                <?php
                $rs2 = $pdo->query("
                    SELECT DISTINCT Service FROM transactions 
                    ORDER BY FIELD(Service, 'Airtel Money', 'MTN Money', 'Zamtel Money', 'FNB', 'Zanaco')
                ");
                while ($r = $rs2->fetch(PDO::FETCH_ASSOC)) {
                    $s = htmlspecialchars($r['Service']);
                    echo "<option value=\"{$s}\">{$s}</option>";
                }
                ?>
            </select>
        </form>
        <div class="chart-container">
            <h3>Booth Performance</h3>
            <canvas id="chartBoothPerf"></canvas>
        </div>
    </div>
</section>

<!-- JS & Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script src="JS/nav.js"></script>

<script>
const svcColors = {
  'Airtel Money':'#EE1C25',
  'MTN Money':'#FFD100',
  'Zamtel Money':'#009739',
  'FNB':'#00A9E0',
  'Zanaco':'#8A1538'
};
function numberFmt(n){ return 'K ' + (Number(n||0)).toLocaleString(); }
let chartBar, chartPie, chartRevCap, chartEfficiency, chartBoothPerf;

async function fetchJSON(params){
  const res = await fetch('PHP/fetch_data.php?' + new URLSearchParams(params));
  if(!res.ok) throw new Error('Fetch error');
  return res.json();
}

// 1️⃣ Revenue per Booth
async function updateBar(){
  const service = document.getElementById('filterBarService').value;
  const data = await fetchJSON({ chart:'barPerBooth', service });
  if(chartBar) chartBar.destroy();
  chartBar = new Chart(document.getElementById('chartBar').getContext('2d'), {
    type:'bar',
    data:{ labels:data.labels, datasets:[{ label:'Revenue (K)', data:data.data, backgroundColor:'#2c2c2c' }]},
    options:{ responsive:true, plugins:{ datalabels:{ anchor:'end', align:'end', color:'#008000', formatter:v=>numberFmt(v)}}, scales:{ y:{beginAtZero:true}}}
  });
}

// 2️⃣ Pie - Revenue Contribution
async function updatePie(){
  const booth = document.getElementById('filterPieBooth').value;
  const data = await fetchJSON({ chart:'pieService', booth });
  const bg = data.labels.map(l=>svcColors[l]||'#999');
  if(chartPie) chartPie.destroy();
  chartPie = new Chart(document.getElementById('chartPie').getContext('2d'), {
    type:'doughnut',
    data:{ labels:data.labels, datasets:[{ data:data.data, backgroundColor:bg }]},
    options:{ responsive:true, plugins:{ legend:{ position:'bottom' }, datalabels:{ color:'#fff', formatter:(v,ctx)=>{ const s=ctx.chart._metasets[0].total||1; return ((v/s)*100).toFixed(1)+'%'; }}}}
  });
}

// 3️⃣ Revenue vs Transferred
async function updateRevCap(){
  const booth = document.getElementById('filterRevBooth').value;
  const data = await fetchJSON({ chart:'revCap', booth });
  if(chartRevCap) chartRevCap.destroy();
  chartRevCap = new Chart(document.getElementById('chartRevCap').getContext('2d'), {
    type:'bar',
    data:{ labels:data.labels, datasets:[
      { label:'Total Transferred', data:data.transferred, backgroundColor:'#999' },
      { label:'Revenue', data:data.revenue, backgroundColor:'#28B463' }
    ]},
    options:{ responsive:true, plugins:{ datalabels:{ anchor:'end', align:'end', color:'#333', formatter:v=>numberFmt(v)}}, scales:{ y:{beginAtZero:true}}}
  });
}

// 4️⃣ Efficiency
async function updateEfficiency(){
  const booth = document.getElementById('filterEffBooth').value;
  const data = await fetchJSON({ chart:'efficiency', booth });
  if(chartEfficiency) chartEfficiency.destroy();
  chartEfficiency = new Chart(document.getElementById('chartEfficiency').getContext('2d'), {
    type:'bar',
    data:{ labels:data.labels, datasets:[{ label:'Efficiency', data:data.data, backgroundColor:'#2c2c2c' }]},
    options:{ responsive:true, plugins:{ datalabels:{ anchor:'end', align:'end', color:'#000', formatter:v=>v.toFixed(2)}}, scales:{ y:{beginAtZero:true}}}
  });
}

// 5️⃣ Booth Performance
async function updateBoothPerf(){
  const service = document.getElementById('filterBoothService').value;
  const data = await fetchJSON({ chart:'boothPerf', service });
  if(chartBoothPerf) chartBoothPerf.destroy();
  chartBoothPerf = new Chart(document.getElementById('chartBoothPerf').getContext('2d'), {
    type:'bar',
    data:{ labels:data.labels, datasets:[{ label:'Revenue (K)', data:data.data, backgroundColor:'#2c2c2c' }]},
    options:{ responsive:true, plugins:{ datalabels:{ anchor:'end', align:'end', color:'#333', formatter:v=>numberFmt(v)}}, scales:{ y:{beginAtZero:true}}}
  });
}

document.addEventListener('DOMContentLoaded', ()=>{
  updateBar(); updatePie(); updateRevCap(); updateEfficiency(); updateBoothPerf();
  document.getElementById('filterBarService').addEventListener('change', updateBar);
  document.getElementById('filterPieBooth').addEventListener('change', updatePie);
  document.getElementById('filterRevBooth').addEventListener('change', ()=>{updateRevCap(); updateEfficiency();});
  document.getElementById('filterEffBooth').addEventListener('change', updateEfficiency);
  document.getElementById('filterBoothService').addEventListener('change', updateBoothPerf);
});
</script>

</body>
</html>

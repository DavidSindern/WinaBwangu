<?php
// PHP/fetch_data.php
header('Content-Type: application/json; charset=utf-8');
include 'db.php'; // relative to this file; db.php is inside PHP/

$chart = isset($_GET['chart']) ? $_GET['chart'] : '';
$booth = isset($_GET['booth']) ? $conn->real_escape_string($_GET['booth']) : '';
$service = isset($_GET['service']) ? $conn->real_escape_string($_GET['service']) : '';

function safe_num($v){
    if ($v === null || $v === '') return 0;
    return is_numeric($v) ? (float)$v : 0;
}

switch($chart) {

  // 1️⃣ Revenue per Booth (filter by service)
  case 'barPerBooth':
    $where = $service !== '' ? " WHERE Service = '{$service}' " : "";
    $sql = "SELECT Booth, COALESCE(SUM(TransactionAmount * RevenuePerKwacha),0) AS revenue
            FROM transactions
            $where
            GROUP BY Booth
            ORDER BY Booth";
    $res = $conn->query($sql);
    $labels = []; $data = [];
    while($r = $res->fetch_assoc()){
        $labels[] = $r['Booth'];
        $data[] = safe_num($r['revenue']);
    }
    echo json_encode(['labels'=>$labels,'data'=>$data]);
    exit;

  // 2️⃣ Pie: Revenue per Service (filter by booth)
  case 'pieService':
    $where = $booth !== '' ? " WHERE Booth = '{$booth}' " : "";
    $sql = "SELECT Service, COALESCE(SUM(TransactionAmount * RevenuePerKwacha),0) AS revenue
            FROM transactions
            $where
            GROUP BY Service
            ORDER BY FIELD(Service,'Airtel Money','MTN Money','Zamtel Money','FNB','Zanaco')";
    $res = $conn->query($sql);
    $labels=[]; $data=[];
    while($r = $res->fetch_assoc()){
        $labels[] = $r['Service'];
        $data[] = safe_num($r['revenue']);
    }
    echo json_encode(['labels'=>$labels,'data'=>$data]);
    exit;

  // 3️⃣ Revenue vs Total Transferred Amount by Service
  case 'revCap':
    $where = $booth !== '' ? " WHERE Booth = '{$booth}' " : "";
    $sql = "SELECT Service,
                   COALESCE(SUM(TransactionAmount),0) AS transferred,
                   COALESCE(SUM(TransactionAmount * RevenuePerKwacha),0) AS revenue
            FROM transactions
            $where
            GROUP BY Service
            ORDER BY FIELD(Service,'Airtel Money','MTN Money','Zamtel Money','FNB','Zanaco')";
    $res = $conn->query($sql);
    $labels=[]; $transferred=[]; $revenue=[];
    while($r = $res->fetch_assoc()){
        $labels[] = $r['Service'];
        $transferred[] = safe_num($r['transferred']);
        $revenue[] = safe_num($r['revenue']);
    }
    echo json_encode(['labels'=>$labels,'transferred'=>$transferred,'revenue'=>$revenue]);
    exit;

  // 4️⃣ Efficiency Index (Revenue ÷ Total Transferred)
  case 'efficiency':
    $where = $booth !== '' ? " WHERE Booth = '{$booth}' " : "";
    $sql = "SELECT Service,
                   COALESCE(SUM(TransactionAmount),0) AS transferred,
                   COALESCE(SUM(TransactionAmount * RevenuePerKwacha),0) AS revenue
            FROM transactions
            $where
            GROUP BY Service
            ORDER BY FIELD(Service,'Airtel Money','MTN Money','Zamtel Money','FNB','Zanaco')";
    $res = $conn->query($sql);
    $labels=[]; $data=[];
    while($r = $res->fetch_assoc()){
        $labels[] = $r['Service'];
        $transfer = safe_num($r['transferred']);
        $rev = safe_num($r['revenue']);
        $val = ($transfer > 0) ? round($rev / $transfer, 2) : 0;
        $data[] = $val;
    }
    echo json_encode(['labels'=>$labels,'data'=>$data]);
    exit;

  // 5️⃣ Booth Performance (filter by service)
  case 'boothPerf':
    $where = $service !== '' ? " WHERE Service = '{$service}' " : "";
    $sql = "SELECT Booth, COALESCE(SUM(TransactionAmount * RevenuePerKwacha),0) AS revenue
            FROM transactions
            $where
            GROUP BY Booth
            ORDER BY Booth";
    $res = $conn->query($sql);
    $labels=[]; $data=[];
    while($r = $res->fetch_assoc()){
        $labels[] = $r['Booth'];
        $data[] = safe_num($r['revenue']);
    }
    echo json_encode(['labels'=>$labels,'data'=>$data]);
    exit;

  default:
    echo json_encode(['error'=>'unknown chart']);
    exit;
}
?>

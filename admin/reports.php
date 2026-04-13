<?php
include "../db.php";

/* STATUS COUNTS */
$expired = $conn->query("
    SELECT COUNT(*) AS total 
    FROM food_items 
    WHERE expiry_date < CURDATE()
")->fetch_assoc()['total'];

$near = $conn->query("
    SELECT COUNT(*) AS total 
    FROM food_items 
    WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
")->fetch_assoc()['total'];

$safe = $conn->query("
    SELECT COUNT(*) AS total 
    FROM food_items 
    WHERE expiry_date > DATE_ADD(CURDATE(), INTERVAL 3 DAY)
")->fetch_assoc()['total'];

/* TYPE COUNTS */
$types = [];
$result = $conn->query("
    SELECT food_type, COUNT(*) AS total 
    FROM food_items 
    GROUP BY food_type
");

while ($row = $result->fetch_assoc()) {
    $types[$row['food_type']] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports & Graphs</title>
    <link rel="stylesheet" href="../assets/style.css">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .chart-row {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .chart-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .chart-container {
            width: 300px;
            height: 300px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="inventory.php">📦 Inventory</a>
        <a href="expiry-timeline.php">📅 Expiry Timeline</a>
        <a href="search.php">🔍 Search / Filter</a>
        <a href="reports.php" class="active">📈 Reports</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="chart-row">

            <div class="chart-box">
                <h3>Item Status (Pie)</h3>
                <div class="chart-container">
                    <canvas id="statusPie"></canvas>
                </div>
            </div>

            <div class="chart-box">
                <h3>Item Status (Bar)</h3>
                <div class="chart-container">
                    <canvas id="statusBar"></canvas>
                </div>
            </div>

        </div>

        <div class="chart-row">
            <div class="chart-box">
                <h3>Food Type Distribution</h3>
                <div class="chart-container">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
/* STATUS PIE CHART */
new Chart(document.getElementById('statusPie'), {
    type: 'pie',
    data: {
        labels: ['Safe', 'Near Expiry', 'Expired'],
        datasets: [{
            data: [<?= $safe ?>, <?= $near ?>, <?= $expired ?>],
            backgroundColor: ['#16a34a', '#f59e0b', '#dc2626']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

/* STATUS BAR CHART */
new Chart(document.getElementById('statusBar'), {
    type: 'bar',
    data: {
        labels: ['Safe', 'Near Expiry', 'Expired'],
        datasets: [{
            label: 'Items',
            data: [<?= $safe ?>, <?= $near ?>, <?= $expired ?>],
            backgroundColor: ['#16a34a', '#f59e0b', '#dc2626']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

/* FOOD TYPE BAR CHART */
new Chart(document.getElementById('typeChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($types)) ?>,
        datasets: [{
            label: 'Items',
            data: <?= json_encode(array_values($types)) ?>,
            backgroundColor: '#2563eb'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
<script src="../assets/sidebar.js"></script>
</body>
</html>

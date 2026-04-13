<?php
include "../db.php";
include "sidebar.php";

/* TOTAL ITEMS */
$total = $conn->query("SELECT COUNT(*) AS total FROM food_items")->fetch_assoc()['total'];

/* EXPIRED ITEMS */
$expired = $conn->query("
    SELECT COUNT(*) AS expired 
    FROM food_items 
    WHERE expiry_date < CURDATE()
")->fetch_assoc()['expired'];

/* NEAR EXPIRY */
$near = $conn->query("
    SELECT COUNT(*) AS near_expiry 
    FROM food_items 
    WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
")->fetch_assoc()['near_expiry'];

/* SAFE ITEMS */
$safe = $conn->query("
    SELECT COUNT(*) AS safe 
    FROM food_items 
    WHERE expiry_date > DATE_ADD(CURDATE(), INTERVAL 3 DAY)
")->fetch_assoc()['safe'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            padding: 25px;
            border-radius: 12px;
            color: white;
            text-align: center;
            font-size: 18px;
        }
        .stat-card h1 {
            font-size: 40px;
            margin: 10px 0;
        }
        .total { background: #2563eb; }
        .expired { background: #dc2626; }
        .near { background: #f59e0b; }
        .safe { background: #16a34a; }
    </style>
</head>

<body>
<div class="container">

    <!-- MAIN CONTENT ONLY -->
    <div class="main">
        <h2>Dashboard Overview</h2>

        <div class="stats">
            <div class="stat-card total">
                <p>Total Items</p>
                <h1><?= $total ?></h1>
            </div>

            <div class="stat-card expired">
                <p>Expired</p>
                <h1><?= $expired ?></h1>
            </div>

            <div class="stat-card near">
                <p>Near Expiry</p>
                <h1><?= $near ?></h1>
            </div>

            <div class="stat-card safe">
                <p>Safe Items</p>
                <h1><?= $safe ?></h1>
            </div>
        </div>

        <div class="card">
            <h3>Quick Info</h3>
            <p>
                • Items expiring within <b>3 days</b> are marked as <span class="near">Near Expiry</span><br>
                • Expired items require immediate attention<br>
                • Safe items are fresh and usable
            </p>
        </div>
    </div>

</div>
<script src="../assets/sidebar.js"></script>
</body>
</html>

<?php
include "../db.php";
include "sidebar.php";

/* Today date */
$today = date('Y-m-d');

/* 📊 Expired summary */
$summary = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT 
        COUNT(*) AS total_items,
        SUM(quantity) AS total_qty
     FROM food_items
     WHERE expiry_date < CURDATE()"
));

$totalItems = $summary['total_items'] ?? 0;
$totalQty   = $summary['total_qty'] ?? 0;

/* 📋 Fetch expired items (latest first) */
$result = $conn->query("
    SELECT *,
           DATEDIFF(CURDATE(), expiry_date) AS days_expired
    FROM food_items
    WHERE expiry_date < CURDATE()
    ORDER BY expiry_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Expired Items</title>
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        .expired-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        .expired-table th,
        .expired-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .expired-table th {
            background: #dc2626;
            color: white;
        }

        .days {
            font-weight: bold;
            color: #dc2626;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #555;
        }

        .summary-box {
            background: #fff;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            font-weight: 600;
        }
    </style>
</head>

<body>
<div class="main-content">

    <h2>🗑️ Expired Items</h2>

    <!-- 📊 SUMMARY -->
    <div class="summary-box">
        <span>❌ Total Expired Items: <?= $totalItems ?></span>
        <span>📦 Total Quantity Wasted: <?= $totalQty ?></span>
    </div>

    <?php if ($result->num_rows == 0): ?>
        <div class="empty">🎉 No expired items found</div>
    <?php else: ?>
        <table class="expired-table">
            <tr>
                <th>Food</th>
                <th>Type</th>
                <th>Storage</th>
                <th>Quantity</th>
                <th>Expired On</th>
                <th>Days Expired</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['food_name'] ?></td>
                    <td><?= $row['food_type'] ?></td>
                    <td><?= $row['storage'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['expiry_date'] ?></td>
                    <td class="days"><?= $row['days_expired'] ?> days ago</td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>

</div>
<script src="../assets/sidebar.js"></script>
</body>
</html>

<?php
include "../db.php";
include "sidebar.php";

/* 🔍 Highlight support (from expiry timeline) */
$highlight = $_GET['highlight'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        .highlight-row {
            background: #fef3c7 !important; /* soft yellow */
        }
    </style>
</head>

<body>
<div class="container">

    <!-- MAIN CONTENT -->
    <div class="main">
        <h2>Food Inventory</h2>

        <a href="export-inventory.php" class="export-btn">
            ⬇ Export Inventory (CSV)
        </a>
        <br><br>

        <table>
            <tr>
                <th>Food</th>
                <th>Type</th>
                <th>Storage</th>
                <th>Qty</th>
                <th>Status</th>
                <th>Expiry</th>
                <th>Time Left</th>
                <th>Actions</th>
            </tr>

            <?php
            $result = $conn->query("
                SELECT *, DATEDIFF(expiry_date, CURDATE()) AS days_left
                FROM food_items
            ");

            while ($row = $result->fetch_assoc()) {

                /* STATUS */
                if ($row['days_left'] < 0) {
                    $status = "<span class='expired'>Expired</span>";
                } elseif ($row['days_left'] <= 3) {
                    $status = "<span class='near'>Near Expiry</span>";
                } else {
                    $status = "<span class='safe'>Safe</span>";
                }

                /* TIME LEFT */
                if ($row['days_left'] < 0) {
                    $timeLeft = "<span class='expired'>Expired</span>";
                } elseif ($row['days_left'] == 0) {
                    $timeLeft = "<span class='near'>Today</span>";
                } else {
                    $timeLeft = $row['days_left'] . " days";
                }

                /* 🔥 Highlight row if matched */
                $rowClass = ($row['food_name'] === $highlight) ? "highlight-row" : "";

                echo "
                <tr class='$rowClass'>
                    <td>{$row['food_name']}</td>
                    <td>{$row['food_type']}</td>
                    <td>{$row['storage']}</td>
                    <td>{$row['quantity']}</td>
                    <td>$status</td>
                    <td>{$row['expiry_date']}</td>
                    <td>$timeLeft</td>
                    <td>
                        <a href='edit-item.php?id={$row['id']}'>✏️ Edit</a> |
                        <a href='delete-item.php?id={$row['id']}'
                           onclick=\"return confirm('Are you sure you want to delete this item?');\">
                           🗑️ Delete
                        </a>
                    </td>
                </tr>
                ";
            }
            ?>
        </table>
    </div>

</div>
<script src="../assets/sidebar.js"></script>
</body>
</html>

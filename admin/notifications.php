<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit;
}

include "../db.php";
include "sidebar.php";

/* Dates */
$today = date('Y-m-d');
$near  = date('Y-m-d', strtotime('+3 days'));

/* Fetch expiry-based notifications */
$query = "
    SELECT food_name, expiry_date
    FROM food_items
    WHERE expiry_date <= '$near'
    ORDER BY expiry_date ASC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <div class="main">
        <h2>🔔 Notifications</h2>

        <?php if (mysqli_num_rows($result) == 0): ?>
            <p>No notifications.</p>
        <?php else: ?>
            <ul>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>

                    <?php
                    if ($row['expiry_date'] < $today) {
                        $status = "❌ Expired";
                    } elseif ($row['expiry_date'] == $today) {
                        $status = "⚠ Expiring Today";
                    } else {
                        $status = "⏰ Near Expiry";
                    }
                    ?>

                    <li style="margin-bottom:12px;">
                        <strong><?= $row['food_name'] ?></strong><br>
                        <small><?= $status ?> — <?= $row['expiry_date'] ?></small>
                    </li>

                <?php endwhile; ?>
            </ul>
        <?php endif; ?>

    </div>
</div>
<script src="../assets/sidebar.js"></script>
</body>
</html>

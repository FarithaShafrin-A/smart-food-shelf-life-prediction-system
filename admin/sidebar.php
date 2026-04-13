<?php
include "../db.php";

/* Notification logic */
$today = date('Y-m-d');
$near  = date('Y-m-d', strtotime('+3 days'));

$notifItems = [];
$notifCount = 0;

$notifQuery = "
    SELECT food_name, expiry_date
    FROM food_items
    WHERE expiry_date <= '$near'
    ORDER BY expiry_date ASC
";

$notifRes = mysqli_query($conn, $notifQuery);

if ($notifRes) {
    $notifCount = mysqli_num_rows($notifRes);
    while ($row = mysqli_fetch_assoc($notifRes)) {
        $notifItems[] = $row;
    }
}
?>

<div class="sidebar">
    <h2>Admin</h2>

    <a href="dashboard.php">📊 Dashboard</a>
    <a href="add-item.php">➕ Add Item</a>
    <a href="inventory.php">📦 Inventory</a>
    <a href="expiry-timeline.php">📅 Expiry Timeline</a>
    <a href="expired-items.php">🗑️ Expired Items</a>
    <a href="search.php">🔍 Search / Filter</a>
    <a href="reports.php">📈 Reports</a>

    <!-- 🔔 Notifications -->
    <div class="notification-wrapper">
        <a href="notifications.php" id="notifBtn">
            🔔 Notifications
            <?php if ($notifCount > 0): ?>
                <span class="badge"><?= $notifCount ?></span>
            <?php endif; ?>
        </a>

        <?php if ($notifCount > 0): ?>
            <div class="notification-dropdown" id="notifBox">
                <?php foreach ($notifItems as $item): ?>

                    <?php
                    if ($item['expiry_date'] < $today) {
                        $status = "❌ Expired";
                    } elseif ($item['expiry_date'] == $today) {
                        $status = "⚠ Expiring Today";
                    } else {
                        $status = "⏰ Near Expiry";
                    }
                    ?>

                    <a href="notifications.php">
                        <strong><?= htmlspecialchars($item['food_name']) ?></strong><br>
                        <small><?= $status ?> — <?= $item['expiry_date'] ?></small>
                    </a>

                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <a href="logout.php">🚪 Logout</a>
</div>

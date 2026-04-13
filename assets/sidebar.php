<?php
include "../db.php";

// unread notifications count
$notifyCount = $conn->query("
    SELECT COUNT(*) AS total 
    FROM notifications 
    WHERE is_read = 0
")->fetch_assoc()['total'];
?>

<div class="sidebar">
    <h2>Admin</h2>

    <a href="dashboard.php">📊 Dashboard</a>
    <a href="add-item.php">➕ Add Item</a>
    <a href="inventory.php">📦 Inventory</a>
    <a href="expiry-timeline.php">📅 Expiry Timeline</a>
    <a href="search.php">🔍 Search / Filter</a>

    <a href="notifications.php" class="notification-link">
        🔔 Notifications
        <?php if ($notifyCount > 0): ?>
            <span class="badge"><?= $notifyCount ?></span>
        <?php endif; ?>
    </a>

    <a href="logout.php">🚪 Logout</a>
</div>

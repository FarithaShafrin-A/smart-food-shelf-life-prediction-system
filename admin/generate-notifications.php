<?php
include "../db.php";

$items = $conn->query("
    SELECT id, food_name, expiry_date
    FROM food_items
    WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
");

while ($item = $items->fetch_assoc()) {

    $daysLeft = (strtotime($item['expiry_date']) - strtotime(date('Y-m-d'))) / 86400;

    if ($daysLeft < 0) {
        $message = "❌ {$item['food_name']} has expired";
    } else {
        $message = "⚠️ {$item['food_name']} is near expiry";
    }

    // Prevent duplicate
    $check = $conn->prepare("
        SELECT id FROM notifications 
        WHERE food_item_id = ? AND message = ?
    ");
    $check->bind_param("is", $item['id'], $message);
    $check->execute();
    $exists = $check->get_result();

    if ($exists->num_rows === 0) {
        $insert = $conn->prepare("
            INSERT INTO notifications (food_item_id, message, is_read, created_at)
            VALUES (?, ?, 0, NOW())
        ");
        $insert->bind_param("is", $item['id'], $message);
        $insert->execute();
    }
}
